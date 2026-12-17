<?php

namespace App\Services\Localization;

use NumberFormatter as IntlNumberFormatter;

class NumberFormatter
{
    public function format(float|int $number, int $decimals = 2): string
    {
        $locale = config(
            'localization.languages.' . app()->getLocale() . '.format.number_locale'
        );

        $formatter = new IntlNumberFormatter(
            $locale,
            IntlNumberFormatter::DECIMAL
        );

        $formatter->setAttribute(
            IntlNumberFormatter::FRACTION_DIGITS,
            $decimals
        );

        return $formatter->format($number);
    }

    public function currency(float|int $amount): string
    {
        $locale = config(
            'localization.languages.' . app()->getLocale() . '.format.number_locale'
        );

        $formatter = new IntlNumberFormatter(
            $locale,
            IntlNumberFormatter::CURRENCY
        );

        return $formatter->formatCurrency(
            $amount,
            config('localization.currency.code')
        );
    }
}
