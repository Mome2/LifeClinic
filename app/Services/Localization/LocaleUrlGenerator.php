<?php

namespace App\Services\Localization;

use Illuminate\Http\Request;

class LocaleUrlGenerator
{
    public function generate(Request $request, string $locale): string
    {
        $referer = $request->headers->get('referer');

        if (! $referer) {
            return url("/{$locale}");
        }

        $refererParts = parse_url($referer);

        // Prevent redirecting to external websites.
        if (
            ! $refererParts ||
            ($refererParts['host'] ?? null) !== $request->getHost()
        ) {
            return url("/{$locale}");
        }

        $path = $refererParts['path'] ?? '/';
        $segments = explode('/', trim($path, '/'));

        // Replace an existing locale prefix.
        if (
            isset($segments[0]) &&
            app(LocaleManager::class)->isSupported($segments[0])
        ) {
            $segments[0] = $locale;
        } else {
            array_unshift($segments, $locale);
        }

        $url = '/' . implode('/', $segments);

        if (! empty($refererParts['query'])) {
            $url .= '?' . $refererParts['query'];
        }

        return url($url);
    }
}
