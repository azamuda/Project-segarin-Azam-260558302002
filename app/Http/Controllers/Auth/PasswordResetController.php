<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{
    /**
     * Kirim tautan atur ulang kata sandi ke email pengguna secara aman.
     *
     * @throws ValidationException
     */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $email = Str::lower(trim((string) $request->input('email', '')));
        $request->merge(['email' => $email]);

        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $ip = $request->ip() ?? 'unknown';
        $ipKey = 'password-reset-ip:'.$ip;
        $throttleKey = 'password-reset:'.$validated['email'].'|'.$ip;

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

        $status = Password::sendResetLink(['email' => $validated['email']]);

        if (in_array($status, [Password::RESET_LINK_SENT, Password::INVALID_USER], true)) {
            return back()->with(
                'status',
                'Jika alamat email tersebut terdaftar di SegarIn, tautan pengaturan ulang kata sandi telah dikirimkan.'
            );
        }

        throw ValidationException::withMessages([
            'email' => __($status),
        ]);
    }

    /**
     * Validasi token reset dan perbarui kata sandi pengguna.
     *
     * @throws ValidationException
     */
    public function reset(Request $request): RedirectResponse
    {
        $email = Str::lower(trim((string) $request->input('email', '')));
        $request->merge(['email' => $email]);

        $ip = $request->ip() ?? 'unknown';
        $ipKey = 'password-reset-confirm-ip:'.$ip;
        $throttleKey = 'password-reset-confirm:'.$email.'|'.$ip;

        if (RateLimiter::tooManyAttempts($throttleKey, 5) || RateLimiter::tooManyAttempts($ipKey, 15)) {
            $seconds = max(
                RateLimiter::availableIn($throttleKey),
                RateLimiter::availableIn($ipKey)
            );

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan reset kata sandi. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        RateLimiter::hit($throttleKey, 60);
        RateLimiter::hit($ipKey, 60);

        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'confirmed', PasswordRule::defaults()],
        ]);

        $status = Password::reset(
            [
                'email' => $validated['email'],
                'password' => $validated['password'],
                'password_confirmation' => (string) $request->input('password_confirmation', ''),
                'token' => $validated['token'],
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

            return redirect()->route('login')->with('status', __($status));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}
