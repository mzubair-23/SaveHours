<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Checks that a form was filled in by a person.
 */
class FormGuard
{
    private const MIN_SECONDS = 2;

    private const MAX_SECONDS = 86400;

    /**
     * An encrypted "opened at" time, so scripts cannot make one up.
     */
    public static function token(): string
    {
        return Crypt::encryptString((string) now()->getTimestamp());
    }

    /**
     * Why the token is refused, or null when it is fine.
     */
    public static function tokenError(mixed $token): ?string
    {
        try {
            $age = now()->getTimestamp() - (int) Crypt::decryptString(is_string($token) ? $token : '');
        } catch (DecryptException) {
            $age = PHP_INT_MAX;
        }

        return match (true) {
            $age > self::MAX_SECONDS => 'This form has expired. Please refresh the page and try again.',
            $age < self::MIN_SECONDS => 'That was very quick! Please wait a moment and send it again.',
            default => null,
        };
    }

    public static function turnstileEnabled(): bool
    {
        return filled(config('services.turnstile.site_key')) && filled(config('services.turnstile.secret_key'));
    }

    /**
     * Ask Cloudflare whether the visitor passed the Turnstile check.
     */
    public static function passesTurnstile(mixed $response, ?string $ip): bool
    {
        if (! self::turnstileEnabled()) {
            return true;
        }

        if (! is_string($response) || $response === '' || strlen($response) > 2048) {
            return false;
        }

        try {
            return Http::asForm()->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => config('services.turnstile.secret_key'),
                    'response' => $response,
                    'remoteip' => $ip,
                ])
                ->throw()
                ->json('success') === true;
        } catch (Throwable $e) {
            // Cloudflare being unreachable must not cost the business an enquiry; the other checks still apply.
            report($e);

            return true;
        }
    }
}
