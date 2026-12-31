<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecaptchaService
{
    private const MIN_SCORE = 0.5;

    public static function siteKey(): string
    {
        $db = trim((string) Setting::get('recaptcha_site_key', ''));
        return $db !== '' ? $db : trim((string) env('RECAPTCHA_SITE_KEY', ''));
    }

    public static function secretKey(): string
    {
        $db = trim((string) Setting::get('recaptcha_secret_key', ''));
        return $db !== '' ? $db : trim((string) env('RECAPTCHA_SECRET_KEY', ''));
    }

    /**
     * Active only when explicitly enabled in Admin Settings (or via .env) AND both keys are present.
     */
    public static function isEnabled(): bool
    {
        $flag = Setting::get('recaptcha_enabled', null);
        if ($flag === null) {
            // If no DB setting exists yet, auto-enable only when both .env keys are set
            return self::siteKey() !== '' && self::secretKey() !== '';
        }

        $enabled = in_array((string) $flag, ['1', 'true', 'on', 'yes'], true) || $flag === true;
        return $enabled && self::siteKey() !== '' && self::secretKey() !== '';
    }

    /**
     * Verify a Google reCAPTCHA v3 token for the submitted form.
     *
     * @return array{ok: bool, error: ?string}
     */
    public static function verify(mixed $token, string $expectedAction, ?string $ip = null): array
    {
        if (!self::isEnabled()) {
            return ['ok' => true, 'error' => null];
        }

        $token = is_string($token) ? trim($token) : '';
        if ($token === '') {
            return ['ok' => false, 'error' => 'Spam protection could not verify your submission. Please try again.'];
        }

        try {
            $payload = [
                'secret'   => self::secretKey(),
                'response' => $token,
            ];
            if ($ip) {
                $payload['remoteip'] = $ip;
            }

            $response = Http::asForm()
                ->timeout(8)
                ->post('https://www.google.com/recaptcha/api/siteverify', $payload);

            if (!$response->successful()) {
                Log::warning('reCAPTCHA API HTTP error', ['status' => $response->status()]);
                return ['ok' => false, 'error' => 'Unable to verify reCAPTCHA right now. Please try again.'];
            }

            $json = $response->json();
            $score = $json['score'] ?? null;
            if (($json['success'] ?? false) === true
                && ($json['action'] ?? null) === $expectedAction
                && (is_int($score) || is_float($score))
                && $score >= self::MIN_SCORE && $score <= 1) {
                return ['ok' => true, 'error' => null];
            }

            Log::info('reCAPTCHA verification failed', ['codes' => $json['error-codes'] ?? []]);
            return ['ok' => false, 'error' => 'Google reCAPTCHA verification failed. Please try again.'];
        } catch (\Throwable $e) {
            Log::warning('reCAPTCHA verification exception: ' . $e->getMessage());
            return ['ok' => false, 'error' => 'Unable to verify reCAPTCHA right now. Please try again.'];
        }
    }
}
