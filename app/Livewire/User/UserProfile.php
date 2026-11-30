<?php

namespace App\Livewire\User;

use App\Livewire\Concerns\SyncsAppShell;
use App\Models\FoodItem;
use App\Models\FoodUsage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Profil Pengguna — SegarIn')]
class UserProfile extends Component
{
    use SyncsAppShell;

    public string $name = '';
    public string $email = '';

    // Password Update
    public string $currentPassword = '';
    public string $newPassword = '';
    public string $newPasswordConfirmation = '';

    public function mount(): void
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateProfile(): void
    {
        $user = auth()->user();

        $this->validate([
            'name' => 'required|string|max:100',
        ]);

        $user->update([
            'name' => $this->name,
        ]);

        $this->syncAppShell();
        $this->dispatch('notify', message: 'Profil akun berhasil diperbarui!');
    }

    public function updatePassword(): void
    {
        $user = auth()->user();

        $this->validate([
            'currentPassword' => 'required|current_password',
            'newPassword' => ['required', 'string', Password::min(8), 'same:newPasswordConfirmation'],
            'newPasswordConfirmation' => 'required',
        ]);

        $user->update([
            'password' => Hash::make($this->newPassword),
        ]);

        $this->reset(['currentPassword', 'newPassword', 'newPasswordConfirmation']);
        $this->dispatch('notify', message: 'Kata sandi berhasil diperbarui dengan aman!');
    }

    public function render()
    {
        $user = auth()->user();
        $totalItems = FoodItem::where('user_id', $user->id)->count();
        $totalConsumed = FoodUsage::where('user_id', $user->id)->where('type', 'consumed')->count();
        $totalWasted = FoodUsage::where('user_id', $user->id)->where('type', 'wasted')->count();

        return view('livewire.user.user-profile', [
            'user' => $user,
            'totalItems' => $totalItems,
            'totalConsumed' => $totalConsumed,
            'totalWasted' => $totalWasted,
        ]);
    }
}
