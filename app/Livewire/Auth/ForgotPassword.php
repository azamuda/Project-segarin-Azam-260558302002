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
            'email' => ['required', 'string', 'email'],
        ]);

        $throttleKey = 'password-reset:'.$this->email.'|'.(request()->ip() ?? 'unknown');

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak permintaan reset kata sandi. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        RateLimiter::hit($throttleKey, 60);

        $status = Password::sendResetLink(['email' => $this->email]);

        if ($status === Password::RESET_LINK_SENT) {
            $this->statusMessage = __($status);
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
