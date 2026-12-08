<?php

namespace App\Livewire\Auth;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.guest')]
#[Title('Lupa Kata Sandi - SegarIn')]
class ForgotPassword extends Component
{
    public string $email = '';

    public ?string $statusMessage = null;

    /**
     * Kirim tautan atur ulang kata sandi ke email terdaftar.
     *
     * @throws ValidationException
     */
    public function sendResetLink(): void
    {
        $this->email = Str::lower(trim($this->email));

        $this->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $ip = request()->ip() ?? 'unknown';
        $ipKey = 'password-reset-ip:'.$ip;
        $throttleKey = 'password-reset:'.$this->email.'|'.$ip;

        if (RateLimiter::tooManyAttempts($throttleKey, 5) || RateLimiter::tooManyAttempts($ipKey, 15)) {
            $seconds = max(
                RateLimiter::availableIn($throttleKey),
                RateLimiter::availableIn($ipKey)
            );

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak permintaan reset kata sandi. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        RateLimiter::hit($throttleKey, 60);
        RateLimiter::hit($ipKey, 60);

        $status = Password::sendResetLink(['email' => $this->email]);

        if (in_array($status, [Password::RESET_LINK_SENT, Password::INVALID_USER], true)) {
            $this->statusMessage = 'Jika alamat email tersebut terdaftar di SegarIn, tautan pengaturan ulang kata sandi telah dikirimkan.';
            $this->resetValidation();

            return;
        }

        throw ValidationException::withMessages([
            'email' => __($status),
        ]);
    }

    public function render(): View
    {
        return view('livewire.auth.forgot-password');
    }
}
