<?php

namespace App\Services\Localization;

use Illuminate\Http\Request;

class LocaleSwitcher
{
    public function __construct(
        protected LocaleManager $localeManager
    ) {}

    public function switch(Request $request, string $locale): void
    {
        $this->localeManager->set($locale);

        if ($user = $request->user()) {
            $user->preferences()->withTrashed()->updateOrCreate(
                [],
                ['locale' => $locale]
            );

            return;
        }

        $request->session()->put('locale', $locale);

        $cookie = config('localization.cookie');

        cookie()->queue(
            $cookie['name'],
            $locale,
            $cookie['lifetime'],
            '/',
            null,
            $cookie['secure'] ?? $request->isSecure(),
            $cookie['http_only'],
            false,
            $cookie['same_site']
        );
    }
}
