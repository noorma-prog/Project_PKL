<?php

namespace App\Http\Controllers;

use App\Models\User;
use DomainException;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use UnexpectedValueException;

class GoogleAuthController extends Controller
{
    private const MOBILE_LOGIN_TICKET_PREFIX = 'layanit-mobile-google-login:';

    private const MOBILE_REGISTRATION_TICKET_PREFIX = 'layanit-mobile-google-registration:';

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

    public function handleProviderCallback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()->route('login')->with('error', 'Login dengan Google dibatalkan.');
        }

        if (! $this->isConfigured()) {
            return redirect()->route('login')->with(
                'error',
                'Login Google belum dikonfigurasi. Hubungi Administrator.'
            );
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            return redirect()->route('login')->with(
                'error',
                'Sesi login Google tidak valid atau telah kedaluwarsa. Silakan coba kembali.'
            );
        }

        $googleEmail = strtolower(trim((string) $googleUser->getEmail()));
        $googleIdentity = $googleUser->getRaw();
        $googleEmailVerified = ($googleIdentity['email_verified'] ?? $googleIdentity['verified_email'] ?? false) === true;

        if (! $googleEmailVerified || ! filter_var($googleEmail, FILTER_VALIDATE_EMAIL)) {
            return $this->denyLogin();
        }

        $matchingUsers = User::query()
            ->whereRaw('LOWER(email) = ?', [$googleEmail])
            ->limit(2)
            ->get();

        if ($matchingUsers->isEmpty()) {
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
            return $this->denyLogin();
        }

        $user = $matchingUsers->first();

        if (! $user) {
            return $this->denyLogin();
        }

        $loginError = $this->loginRestrictionMessage($user);
        if ($loginError !== null) {
            return redirect()->route('login')->with('error', $loginError);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($this->dashboardRouteName($user));
    }

    public function exchangeMobileIdToken(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_token' => ['required', 'string', 'max:8192'],
        ]);
        $webClientId = config('services.google.client_id');
        $androidClientId = config('services.google.android_client_id');

        if (! is_string($webClientId) || ! filled($webClientId)
            || ! is_string($androidClientId) || ! filled($androidClientId)) {
            return response()->json([
                'message' => 'Login Google mobile belum dikonfigurasi di server.',
            ], 503);
        }

        try {
            $keySet = Cache::remember('google:openid:key-set', now()->addHour(), function (): array {
                $response = Http::acceptJson()
                    ->timeout(8)
                    ->get('https://www.googleapis.com/oauth2/v3/certs');

                if (! $response->successful() || ! is_array($response->json('keys'))) {
                    throw new ConnectionException('Google signing keys are unavailable.');
                }

                return $response->json();
            });

            $claims = JWT::decode($validated['id_token'], JWK::parseKeySet($keySet));
        } catch (ConnectionException) {
            return response()->json([
                'message' => 'Layanan verifikasi Google sedang tidak tersedia. Coba lagi nanti.',
            ], 503);
        } catch (DomainException|InvalidArgumentException|UnexpectedValueException) {
            return response()->json([
                'message' => 'Token Google tidak valid atau telah kedaluwarsa.',
            ], 401);
        }

        $audiences = is_array($claims->aud ?? null)
            ? $claims->aud
            : [$claims->aud ?? null];
        $issuer = $claims->iss ?? null;
        $authorizedParty = $claims->azp ?? null;
        $email = strtolower(trim((string) ($claims->email ?? '')));

        if (! in_array($webClientId, $audiences, true)
            || ! in_array($issuer, ['accounts.google.com', 'https://accounts.google.com'], true)
            || $authorizedParty !== $androidClientId
            || ($claims->email_verified ?? false) !== true
            || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ! is_string($claims->sub ?? null)
            || $claims->sub === ''
            || ! is_numeric($claims->exp ?? null)
            || ! is_numeric($claims->iat ?? null)) {
            return response()->json([
                'message' => 'Akun Google ini belum memiliki akses ke LayanIT.',
            ], 401);
        }

        $matchingUsers = User::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->limit(2)
            ->get();

        if ($matchingUsers->isEmpty()) {
            $googleName = is_string($claims->name ?? null) ? trim($claims->name) : null;

            return response()->json([
                'registration_ticket' => $this->issueMobileRegistrationTicket($email, $googleName),
            ]);
        }

        if ($matchingUsers->count() !== 1) {
            return response()->json([
                'message' => 'Akun Google ini belum terdaftar atau belum memiliki akses ke LayanIT.',
            ], 403);
        }

        $user = $matchingUsers->first();
        if (! $user || $this->loginRestrictionMessage($user) !== null) {
            return response()->json([
                'message' => 'Akun Google ini belum terdaftar atau belum memiliki akses ke LayanIT.',
            ], 403);
        }

        return response()->json([
            'ticket' => $this->issueMobileLoginTicket($user),
        ]);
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

    public function consumeMobileRegistration(Request $request): RedirectResponse
    {
        $ticket = $request->query('ticket');
        if (! is_string($ticket) || preg_match('/\A[A-Za-z0-9]{64}\z/', $ticket) !== 1) {
            return redirect()->route('login')->with(
                'error',
                'Sesi pendaftaran Google mobile tidak valid atau telah kedaluwarsa. Silakan coba kembali.'
            );
        }

        $cache = Cache::store('file');
        $ticketKey = $this->mobileRegistrationTicketKey($ticket);
        $registration = $cache->lock($ticketKey.':consume', 5)
            ->block(2, fn () => $cache->pull($ticketKey));

        if (! is_array($registration) || ! is_string($registration['email'] ?? null)) {
            return redirect()->route('login')->with(
                'error',
                'Sesi pendaftaran Google mobile tidak valid atau telah kedaluwarsa. Silakan coba kembali.'
            );
        }

        $email = strtolower(trim($registration['email']));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->route('login')->with(
                'error',
                'Sesi pendaftaran Google mobile tidak valid atau telah kedaluwarsa. Silakan coba kembali.'
            );
        }

        if (User::query()->whereRaw('LOWER(email) = ?', [$email])->exists()) {
            return redirect()->route('login')->with(
                'error',
                'Email Google ini sudah terdaftar. Silakan masuk menggunakan akun yang ada.'
            );
        }

        $name = $registration['name'] ?? null;
        $request->session()->put('google_registration', [
            'email' => $email,
            'name' => is_string($name) && trim($name) !== '' ? trim($name) : null,
            'expires_at' => now()->addMinutes(15)->timestamp,
        ]);

        return redirect()->route('register')->with(
            'google_registration_notice',
            'Email Google belum terdaftar. Lengkapi formulir untuk mendaftar sebagai User/Pelapor.'
        );
    }

    private function issueMobileLoginTicket(User $user): string
    {
        $ticket = Str::random(64);
        Cache::store('file')->put(
            $this->mobileLoginTicketKey($ticket),
            $user->getKey(),
            now()->addSeconds(self::MOBILE_LOGIN_TICKET_TTL_SECONDS)
        );

        return $ticket;
    }

    private function issueMobileRegistrationTicket(string $email, ?string $name): string
    {
        $ticket = Str::random(64);
        Cache::store('file')->put(
            $this->mobileRegistrationTicketKey($ticket),
            ['email' => $email, 'name' => $name],
            now()->addSeconds(self::MOBILE_LOGIN_TICKET_TTL_SECONDS)
        );

        return $ticket;
    }

    private function mobileLoginTicketKey(string $ticket): string
    {
        return self::MOBILE_LOGIN_TICKET_PREFIX.hash('sha256', $ticket);
    }

    private function mobileRegistrationTicketKey(string $ticket): string
    {
        return self::MOBILE_REGISTRATION_TICKET_PREFIX.hash('sha256', $ticket);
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
