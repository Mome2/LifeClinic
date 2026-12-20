<?php

namespace App\Services;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\Facades\Log;
use Throwable;

class CloudflareTurnstile
{
    public function __construct(
        private readonly HttpFactory $http,
    ) {}

    public function isConfigured(): bool
    {
        return filled(config('app.turnstile.site_key'))
            && filled(config('app.turnstile.secret_key'))
            && filled(config('app.turnstile.verify_url'));
    }

    public function verify(?string $token, ?string $ip = null): bool
    {
        if (blank($token) || ! $this->isConfigured()) {
            return false;
        }

        try {
            $response = $this->http
                ->timeout(5)
                ->asForm()
                ->post(config('app.turnstile.verify_url'), array_filter([
                    'secret' => config('app.turnstile.secret_key'),
                    'response' => $token,
                    'remoteip' => $ip,
                ]));

            if (! $response->successful()) {
                return false;
            }

            return (bool) $response->json('success', false);
        } catch (Throwable $e) {
            Log::warning('Turnstile verification failed', [
                'exception' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
