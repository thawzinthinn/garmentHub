<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class ReCaptcha
{
    public static function enabled(): bool
    {
        return filled(config('services.recaptcha.site_key'))
            && filled(config('services.recaptcha.secret_key'));
    }

    public static function verify(?string $token, string $action): bool
    {
        if (! self::enabled()) {
            return true;
        }

        if (! $token) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->acceptJson()
                ->timeout(5)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $token,
                ]);
        } catch (\Throwable $exception) {
            Log::warning('reCAPTCHA verification request failed.', [
                'message' => $exception->getMessage(),
            ]);

            return false;
        }

        if (! $response->successful()) {
            return false;
        }

        $payload = $response->json();

        return ($payload['success'] ?? false)
            && ($payload['score'] ?? 0) >= (float) config('services.recaptcha.minimum_score', 0.3)
            && (empty($payload['action']) || $payload['action'] === $action);
    }
}
