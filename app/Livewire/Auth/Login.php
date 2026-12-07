<?php

namespace App\Livewire\Auth;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.guest')]
#[Title('Masuk - SegarIn')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public ?string $demoNotice = null;

    /**
     * Isi kredensial demo cepat untuk pengujian antarmuka.
     */
    public function fillDemo(string $email, string $roleLabel): void
    {
        abort_unless(app()->environment(['local', 'staging', 'testing']), 403);

        $this->email = $email;
        $this->password = 'password123';
        $this->demoNotice = "{$roleLabel} ({$email}) siap digunakan. Klik Masuk ke SegarIn.";
        $this->resetValidation();
    }

    /**
     * Validasi kredensial dan autentikasi pengguna ke sistem SegarIn.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->email = Str::lower(trim($this->email));

        $credentials = $this->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($this->email).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            ]);
        }

        if (! Auth::attempt($credentials, $this->remember)) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($throttleKey);
        Session::regenerate();

        $defaultRoute = Auth::user()->isAdmin()
            ? route('admin.dashboard')
            : route('dashboard');

        $this->redirectIntended(default: $defaultRoute);
    }

    public function render(): View
    {
        return view('livewire.auth.login');
    }
}
