<?php

namespace App\Services\Localization;

use Illuminate\Http\Request;

class LocaleResolver
{
    public function __construct(
        protected LocaleManager $localeManager
    ) {}

    public function resolve(Request $request): string
    {
        $defaultLocale = config('app.locale');
        $supported = $this->localeManager->supportedLocales();
        // Authenticated users: saved preference first.
        if ($user = $request->user()) {
            $preferredLocale = $user->preferences?->locale;

            if (
                $preferredLocale &&
                $this->localeManager->isSupported($preferredLocale)
            ) {
                return $preferredLocale;
            }
            $urlLocale = $request->route('locale') ?? $this->refererLocale($request);

            return $urlLocale && $this->localeManager->isSupported($urlLocale)
                ? $urlLocale
                : $defaultLocale;
        }

        // Guests: URL prefix first.
        $urlLocale = $request->segment(1);
        if ($urlLocale && in_array($urlLocale, $supported, true)) {
            return $urlLocale;
        }

        $sessionLocale = $request->session()->get('locale');

        if ($sessionLocale && $this->localeManager->isSupported($sessionLocale)) {
            return $sessionLocale;
        }

        // Cookie preference.
        $cookieLocale = $request->cookie(config('localization.cookie.name'));

        if ($cookieLocale && $this->localeManager->isSupported($cookieLocale)) {
            return $cookieLocale;
        }

        // Browser language.
        foreach ($request->getLanguages() as $browserLocale) {
            $browserLocale = str_replace('-', '_', $browserLocale);

            if ($this->localeManager->isSupported($browserLocale)) {
                return $browserLocale;
            }

            $baseLocale = strtolower(explode('_', $browserLocale)[0]);

            if ($this->localeManager->isSupported($baseLocale)) {
                return $baseLocale;
            }
        }

        // Application default.
        return $defaultLocale;
    }

    private function refererLocale(Request $request): ?string
    {
        if (! $request->hasHeader('X-Livewire')) {
            return null;
        }

        $referer = parse_url((string) $request->headers->get('referer'));

        if (($referer['host'] ?? null) !== $request->getHost()) {
            return null;
        }

        $segment = explode('/', trim($referer['path'] ?? '', '/'))[0] ?? null;

        return $segment && $this->localeManager->isSupported($segment) ? $segment : null;
    }
}
