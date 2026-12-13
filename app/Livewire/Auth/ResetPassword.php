<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.guest')]
#[Title('Atur Ulang Kata Sandi - SegarIn')]
class ResetPassword extends Component
{
    #[Locked]
    public string $token = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = $this->resolveEmailFromResetToken($token, (string) request()->query('email', ''));
    }

    /**
     * Ambil email pemilik token reset langsung dari database password_reset_tokens agar tidak mengandalkan query string mentah.
     */
    private function resolveEmailFromResetToken(string $token, string $candidateEmail): string
    {
        $trimmedToken = trim($token);

        if ($trimmedToken === '') {
            return '';
        }

        $table = (string) config('auth.passwords.users.table', 'password_reset_tokens');
        $expireMinutes = (int) config('auth.passwords.users.expire', 60);
        $cutoff = now()->subMinutes($expireMinutes);
        $normalizedCandidate = Str::lower(trim($candidateEmail));

        if ($normalizedCandidate !== '' && filter_var($normalizedCandidate, FILTER_VALIDATE_EMAIL) !== false) {
            $matched = DB::table($table)
                ->where('email', $normalizedCandidate)
                ->where('created_at', '>=', $cutoff)
                ->first(['email', 'token']);

            if ($matched !== null && Hash::check($trimmedToken, (string) $matched->token)) {
                return (string) $matched->email;
            }
        }

        $recentRecords = DB::table($table)
            ->where('created_at', '>=', $cutoff)
            ->orderByDesc('created_at')
            ->limit(50)
            ->get(['email', 'token']);

        foreach ($recentRecords as $record) {
            if (Hash::check($trimmedToken, (string) $record->token)) {
                return (string) $record->email;
            }
        }

        return '';
    }

    /**
     * Validasi token dan simpan kata sandi baru pengguna.
     *
     * @throws ValidationException
     */
    public function resetPassword(): RedirectResponse
    {
        $this->email = Str::lower(trim($this->email));

        $this->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'confirmed', PasswordRule::defaults()],
        ]);

        $ip = request()->ip() ?? 'unknown';
        $ipKey = 'password-reset-confirm-ip:'.$ip;
        $throttleKey = 'password-reset-confirm:'.$this->email.'|'.$ip;

        if (RateLimiter::tooManyAttempts($throttleKey, 5) || RateLimiter::tooManyAttempts($ipKey, 15)) {
            $seconds = max(
                RateLimiter::availableIn($throttleKey),
                RateLimiter::availableIn($ipKey)
            );
            $this->reset('password', 'password_confirmation');

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan reset kata sandi. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $status = Password::reset(
            [
                'email' => $this->email,
                'password' => $this->password,
                'password_confirmation' => $this->password_confirmation,
                'token' => $this->token,
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            RateLimiter::clear($throttleKey);
            RateLimiter::clear($ipKey);

            return redirect()->route('login')->with('status', __($status));
        }

        RateLimiter::hit($throttleKey, 60);
        RateLimiter::hit($ipKey, 60);
        $this->reset('password', 'password_confirmation');

        throw ValidationException::withMessages([
            'email' => __($status),
        ]);
    }

    public function render(): View
    {
        return view('livewire.auth.reset-password');
    }
}
