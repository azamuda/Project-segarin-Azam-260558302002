<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use App\Services\ExpiryReminderService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Profil Pengguna — SegarIn')]
class UserProfile extends Component
{
    use SyncsAppShell;

    public string $name = '';

    #[Locked]
    public string $email = '';

    // Password Update
    public string $currentPassword = '';

    public string $newPassword = '';

    public string $newPasswordConfirmation = '';

    // Expiry Reminder Preferences
    public bool $expiryRemindersEnabled = true;

    public int $expiryReminderDays = 3;

    public function mount(): void
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->expiryRemindersEnabled = (bool) ($user->expiry_reminders_enabled ?? true);
        $this->expiryReminderDays = (int) ($user->expiry_reminder_days ?? 3);
    }

    public function updateProfile(): void
    {
        $user = auth()->user();

        $this->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $user->update([
            'name' => trim($this->name),
        ]);

        $this->name = $user->name;
        $this->syncAppShell();
        $this->dispatch('notify', message: 'Profil akun berhasil diperbarui!');
    }

    public function updatePassword(): void
    {
        $user = auth()->user();
        $throttleKey = 'profile-password:'.$user->id;

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->reset(['currentPassword', 'newPassword', 'newPasswordConfirmation']);

            throw ValidationException::withMessages([
                'currentPassword' => "Terlalu banyak percobaan ubah kata sandi. Silakan tunggu {$seconds} detik lagi.",
            ]);
        }

        $this->validate([
            'currentPassword' => ['required', 'string'],
            'newPassword' => ['required', 'string', Password::defaults(), 'same:newPasswordConfirmation'],
            'newPasswordConfirmation' => ['required', 'string'],
        ]);

        if (! Hash::check($this->currentPassword, (string) $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'currentPassword' => __('validation.current_password'),
            ]);
        }

        $user->forceFill([
            'password' => Hash::make($this->newPassword),
            'remember_token' => Str::random(60),
        ])->save();

        RateLimiter::clear($throttleKey);
        Session::regenerate();

        $this->reset(['currentPassword', 'newPassword', 'newPasswordConfirmation']);
        $this->dispatch('notify', message: 'Kata sandi berhasil diperbarui dengan aman!');
    }

    public function updateReminderPreferences(): void
    {
        $user = auth()->user();

        $validated = $this->validate([
            'expiryRemindersEnabled' => ['required', 'boolean'],
            'expiryReminderDays' => ['required', 'integer', Rule::in(ExpiryReminderService::ALLOWED_DAYS)],
        ]);

        $user->update([
            'expiry_reminders_enabled' => (bool) $validated['expiryRemindersEnabled'],
            'expiry_reminder_days' => (int) $validated['expiryReminderDays'],
        ]);

        $this->dispatch('notify', message: 'Preferensi pengingat kedaluwarsa berhasil disimpan!');
    }

    public function sendReminderNow(ExpiryReminderService $reminderService): void
    {
        $user = auth()->user();
        $throttleKey = 'expiry-reminder-manual:'.$user->id;

        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->dispatch('notify', message: "Terlalu banyak permintaan kirim ringkasan. Silakan tunggu {$seconds} detik lagi.");

            return;
        }

        RateLimiter::hit($throttleKey, 600);

        $sent = $reminderService->sendDigestForUser($user, force: true);

        if ($sent) {
            $this->dispatch('notify', message: 'Ringkasan pengingat bahan kedaluwarsa telah dikirim ke email Anda.');
        } else {
            $this->dispatch('notify', message: 'Semua stok aktif Anda saat ini masih aman dari jendela kedaluwarsa.');
        }
    }

    public function render()
    {
        $user = auth()->user();
        $totalItems = FoodItem::where('user_id', $user->id)->count();
        $totalConsumed = FoodUsage::where('user_id', $user->id)->where('type', 'consumed')->count();
        $totalWasted = FoodUsage::where('user_id', $user->id)->where('type', 'wasted')->count();
        $urgentPreview = app(ExpiryReminderService::class)->getUrgentItemsForUser($user, $this->expiryReminderDays);
        $urgentPreviewCount = $urgentPreview['expiring']->count() + $urgentPreview['expired']->count();

        return view('livewire.user.user-profile', [
            'user' => $user,
            'totalItems' => $totalItems,
            'totalConsumed' => $totalConsumed,
            'totalWasted' => $totalWasted,
            'urgentPreviewCount' => $urgentPreviewCount,
            'allowedReminderDays' => ExpiryReminderService::ALLOWED_DAYS,
        ]);
    }
}
