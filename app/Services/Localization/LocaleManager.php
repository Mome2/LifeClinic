<?php

namespace App\Services\Localization;

use InvalidArgumentException;

class LocaleManager
{
    public function languages(): array
    {
        return config('localization.languages', []);
    }

    public function supportedLocales(): array
    {
        return array_keys($this->languages());
    }

    public function isSupported(string $locale): bool
    {
        return array_key_exists($locale, $this->languages());
    }

    public function get(string $locale): ?array
    {
        return $this->languages()[$locale] ?? null;
    }

    public function current(): string
    {
        return app()->getLocale();
    }

    public function direction(?string $locale = null): string
    {
        $locale ??= $this->current();

        return $this->get($locale)['direction'] ?? 'ltr';
    }

    public function set(string $locale): void
    {
        if (! $this->isSupported($locale)) {
            throw new InvalidArgumentException(
                "Unsupported locale: {$locale}"
            );
        }

        app()->setLocale($locale);
    }
}
