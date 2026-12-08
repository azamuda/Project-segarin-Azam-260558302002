<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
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
        $this->email = (string) request()->query('email', '');
    }

    /**
     * Validasi token dan simpan kata sandi baru pengguna.
     *
     * @throws ValidationException
     */
    public function resetPassword(): void
    {
        $this->email = Str::lower(trim($this->email));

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

        RateLimiter::hit($throttleKey, 60);
        RateLimiter::hit($ipKey, 60);

        $this->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'confirmed', PasswordRule::defaults()],
        ]);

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
            Session::flash('status', __($status));
            $this->redirect(route('login'));

            return;
        }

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
