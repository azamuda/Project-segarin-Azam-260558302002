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
     * Bersihkan intended URL sesi jika tidak valid atau berasal dari origin eksternal.
     */
    public function mount(): void
    {
        if (session()->has('url.intended') && $this->normalizeSafeIntendedPath(session('url.intended')) === null) {
            session()->forget('url.intended');
        }
    }

    /**
     * Isi kredensial demo cepat untuk pengujian antarmuka lokal.
     */
    public function fillDemo(string $email, string $roleLabel): void
    {
        abort_unless(app()->environment(['local', 'staging']), 403);

        $allowedDemos = [
            'demo@segarin.id' => 'Akun Keluarga',
            'admin@segarin.id' => 'Akun Admin',
        ];

        abort_unless(array_key_exists($email, $allowedDemos), 403);

        $safeLabel = $allowedDemos[$email];
        $this->email = $email;
        $this->password = 'password123';
        $this->demoNotice = __('auth.demo_ready', [
            'role' => $safeLabel,
            'email' => $email,
        ]);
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
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $ipKey = 'login-ip:'.(request()->ip() ?? 'unknown');
        $throttleKey = Str::transliterate(Str::lower($this->email).'|'.(request()->ip() ?? 'unknown'));

        if (RateLimiter::tooManyAttempts($throttleKey, 5) || RateLimiter::tooManyAttempts($ipKey, 25)) {
            $seconds = max(
                RateLimiter::availableIn($throttleKey),
                RateLimiter::availableIn($ipKey)
            );

            $this->reset('password');

            throw ValidationException::withMessages([
                'email' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            ]);
        }

        if (! Auth::attempt($credentials, $this->remember)) {
            RateLimiter::hit($throttleKey, 60);
            RateLimiter::hit($ipKey, 60);
            $this->reset('password');

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($throttleKey);
        Session::regenerate();

        $defaultRoute = Auth::user()->isAdmin()
            ? route('admin.dashboard')
            : route('dashboard');

        $this->redirect($this->resolveSafeIntendedUrl($defaultRoute));
    }

    /**
     * Validasi URL tujuan setelah login agar hanya mengarah ke path same-origin yang aman.
     */
    private function resolveSafeIntendedUrl(string $defaultRoute): string
    {
        $intended = session()->pull('url.intended');
        $safePath = $this->normalizeSafeIntendedPath($intended);

        if ($safePath === null) {
            return $defaultRoute;
        }

        if (! Auth::user()?->isAdmin() && ($safePath === '/admin' || str_starts_with($safePath, '/admin/'))) {
            return $defaultRoute;
        }

        return $safePath;
    }

    /**
     * Normalisasi URL intended menjadi path relatif lokal yang tervalidasi atau null jika tidak aman.
     */
    private function normalizeSafeIntendedPath(mixed $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $trimmed = trim($url);

        if ($trimmed === '' || preg_match('/[\x00-\x1F\x7F\\\\]/', $trimmed) === 1 || str_starts_with($trimmed, '//')) {
            return null;
        }

        $parts = parse_url($trimmed);

        if (! is_array($parts) || isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }

        if (str_starts_with($trimmed, '/')) {
            if (isset($parts['scheme']) || isset($parts['host'])) {
                return null;
            }

            $path = $parts['path'] ?? '/';
        } else {
            $scheme = strtolower((string) ($parts['scheme'] ?? ''));
            $host = strtolower((string) ($parts['host'] ?? ''));
            $requestScheme = strtolower(request()->getScheme());
            $requestHost = strtolower(request()->getHost());

            if (! in_array($scheme, ['http', 'https'], true) || $host === '' || $scheme !== $requestScheme || $host !== $requestHost) {
                return null;
            }

            $urlPort = (int) ($parts['port'] ?? ($scheme === 'https' ? 443 : 80));
            $requestPort = $this->resolveEffectiveRequestPort($requestScheme);

            if ($urlPort !== $requestPort) {
                return null;
            }

            $path = $parts['path'] ?? '/';
        }

        if (! str_starts_with($path, '/') || str_starts_with($path, '//')) {
            return null;
        }

        $normalized = $path;

        if (isset($parts['query']) && $parts['query'] !== '') {
            $normalized .= '?'.$parts['query'];
        }

        if (isset($parts['fragment']) && $parts['fragment'] !== '') {
            $normalized .= '#'.$parts['fragment'];
        }

        return $normalized;
    }

    /**
     * Tentukan port efektif dari request saat ini, termasuk X-Forwarded-Port di balik reverse proxy tepercaya.
     */
    private function resolveEffectiveRequestPort(string $requestScheme): int
    {
        $defaultPort = $requestScheme === 'https' ? 443 : 80;
        $request = request();

        if ($request->isFromTrustedProxy()) {
            $forwardedPort = trim((string) $request->headers->get('X-Forwarded-Port', ''));

            if ($forwardedPort !== '') {
                $firstPort = trim(explode(',', $forwardedPort)[0]);

                if (ctype_digit($firstPort)) {
                    $parsed = (int) $firstPort;

                    if ($parsed >= 1 && $parsed <= 65535) {
                        return $parsed;
                    }
                }
            }

            $hostPort = parse_url($requestScheme.'://'.$request->getHttpHost(), PHP_URL_PORT);

            if (is_int($hostPort) && $hostPort >= 1 && $hostPort <= 65535) {
                return $hostPort;
            }

            if ($request->headers->has('X-Forwarded-Proto')) {
                return $defaultPort;
            }
        }

        $port = $request->getPort();

        return is_int($port) && $port > 0 ? $port : $defaultPort;
    }

    public function render(): View
    {
        return view('livewire.auth.login');
    }
}
