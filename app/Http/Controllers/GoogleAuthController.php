<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class GoogleAuthController extends Controller
{
    private const MOBILE_LOGIN_TICKET_PREFIX = 'layanit-mobile-google-login:';

    private const MOBILE_LOGIN_TICKET_TTL_SECONDS = 90;

    public function redirectToProvider(): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')->with(
                'error',
                'Login Google belum dikonfigurasi. Hubungi Administrator.'
            );
        }

        return Socialite::driver('google')->redirect();
    }

    public function redirectToMobileProvider(Request $request): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return $this->redirectToMobileApp('error', 'not_configured');
        }

        $request->session()->put('mobile_google_login', [
            'expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function handleProviderCallback(Request $request): RedirectResponse
    {
        $mobileLogin = $request->session()->pull('mobile_google_login');
        $isMobileLogin = is_array($mobileLogin)
            && is_int($mobileLogin['expires_at'] ?? null)
            && $mobileLogin['expires_at'] >= now()->timestamp;

        if ($request->filled('error')) {
            if ($isMobileLogin) {
                return $this->redirectToMobileApp('error', 'cancelled');
            }

            return redirect()->route('login')->with('error', 'Login dengan Google dibatalkan.');
        }

        if (! $this->isConfigured()) {
            if ($isMobileLogin) {
                return $this->redirectToMobileApp('error', 'not_configured');
            }

            return redirect()->route('login')->with(
                'error',
                'Login Google belum dikonfigurasi. Hubungi Administrator.'
            );
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            if ($isMobileLogin) {
                return $this->redirectToMobileApp('error', 'invalid_state');
            }

            return redirect()->route('login')->with(
                'error',
                'Sesi login Google tidak valid atau telah kedaluwarsa. Silakan coba kembali.'
            );
        }

        $googleEmail = strtolower(trim((string) $googleUser->getEmail()));
        $googleIdentity = $googleUser->getRaw();
        $googleEmailVerified = ($googleIdentity['email_verified'] ?? $googleIdentity['verified_email'] ?? false) === true;

        if (! $googleEmailVerified || ! filter_var($googleEmail, FILTER_VALIDATE_EMAIL)) {
            if ($isMobileLogin) {
                return $this->redirectToMobileApp('error', 'account_unavailable');
            }

            return $this->denyLogin();
        }

        $matchingUsers = User::query()
            ->whereRaw('LOWER(email) = ?', [$googleEmail])
            ->limit(2)
            ->get();

        if ($matchingUsers->isEmpty()) {
            if ($isMobileLogin) {
                return $this->redirectToMobileApp('error', 'registration_required');
            }

            $request->session()->put('google_registration', [
                'email' => $googleEmail,
                'name' => $googleUser->getName(),
                'expires_at' => now()->addMinutes(15)->timestamp,
            ]);

            return redirect()->route('register')->with(
                'google_registration_notice',
                'Email Google belum terdaftar. Lengkapi formulir untuk mendaftar sebagai User/Pelapor.'
            );
        }

        if ($matchingUsers->count() !== 1) {
            return $isMobileLogin
                ? $this->redirectToMobileApp('error', 'account_unavailable')
                : $this->denyLogin();
        }

        $user = $matchingUsers->first();

        if (! $user) {
            return $isMobileLogin
                ? $this->redirectToMobileApp('error', 'account_unavailable')
                : $this->denyLogin();
        }

        $loginError = $this->loginRestrictionMessage($user);
        if ($loginError !== null) {
            return $isMobileLogin
                ? $this->redirectToMobileApp('error', 'account_unavailable')
                : redirect()->route('login')->with('error', $loginError);
        }

        if ($isMobileLogin) {
            return $this->issueMobileLoginTicket($user);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($this->dashboardRouteName($user));
    }

    public function consumeMobileLogin(Request $request): RedirectResponse
    {
        $ticket = $request->query('ticket');
        if (! is_string($ticket) || preg_match('/\A[A-Za-z0-9]{64}\z/', $ticket) !== 1) {
            return redirect()->route('login')->with(
                'error',
                'Sesi login Google mobile tidak valid atau telah kedaluwarsa. Silakan coba kembali.'
            );
        }

        $cache = Cache::store('file');
        $ticketKey = $this->mobileLoginTicketKey($ticket);
        $userId = $cache->lock($ticketKey.':consume', 5)
            ->block(2, fn () => $cache->pull($ticketKey));
        if ((! is_int($userId) && ! is_string($userId)) || ! ctype_digit((string) $userId)) {
            return redirect()->route('login')->with(
                'error',
                'Sesi login Google mobile tidak valid atau telah kedaluwarsa. Silakan coba kembali.'
            );
        }

        $user = User::query()->find($userId);
        if (! $user) {
            return redirect()->route('login')->with(
                'error',
                'Akun Google ini belum terdaftar atau belum memiliki akses ke LayanIT.'
            );
        }

        $loginError = $this->loginRestrictionMessage($user);
        if ($loginError !== null) {
            return redirect()->route('login')->with('error', $loginError);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($this->dashboardRouteName($user));
    }

    private function issueMobileLoginTicket(User $user): RedirectResponse
    {
        $ticket = Str::random(64);
        Cache::store('file')->put(
            $this->mobileLoginTicketKey($ticket),
            $user->getKey(),
            now()->addSeconds(self::MOBILE_LOGIN_TICKET_TTL_SECONDS)
        );

        return $this->redirectToMobileApp('ticket', $ticket);
    }

    private function mobileLoginTicketKey(string $ticket): string
    {
        return self::MOBILE_LOGIN_TICKET_PREFIX.hash('sha256', $ticket);
    }

    private function redirectToMobileApp(string $key, string $value): RedirectResponse
    {
        $query = http_build_query([$key => $value], '', '&', PHP_QUERY_RFC3986);

        return redirect()->away('layanitmobile://auth/callback?'.$query);
    }

    private function loginRestrictionMessage(User $user): ?string
    {
        if (! in_array($user->role, [
            User::ROLE_ADMIN,
            User::ROLE_PADAL,
            User::ROLE_TEKNISI,
            User::ROLE_USER,
        ], true) || ! $user->is_active) {
            return 'Akun Google ini belum terdaftar atau belum memiliki akses ke LayanIT.';
        }

        if ($user->requiresEmailVerification() && ! $user->hasVerifiedEmail()) {
            return 'Akun LayanIT Anda belum menyelesaikan verifikasi email.';
        }

        if (in_array($user->role, [User::ROLE_PADAL, User::ROLE_TEKNISI], true)
            && ! $user->isApprovalActive()) {
            return $user->isApprovalRejected()
                ? 'Pendaftaran akun Anda ditolak oleh Administrator.'
                : 'Pendaftaran akun Anda masih menunggu persetujuan Administrator.';
        }

        return null;
    }

    private function dashboardRouteName(User $user): string
    {
        return match ($user->role) {
            User::ROLE_ADMIN => 'admin.dashboard',
            User::ROLE_PADAL => 'padal.dashboard',
            User::ROLE_TEKNISI => 'teknisi.dashboard',
            User::ROLE_USER => 'user.dashboard',
        };
    }

    private function isConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'))
            && filled(config('services.google.redirect'));
    }

    private function denyLogin(): RedirectResponse
    {
        return redirect()->route('login')->with(
            'error',
            'Akun Google ini belum terdaftar atau belum memiliki akses ke LayanIT.'
        );
    }
}
