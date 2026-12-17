<?php

namespace App\Services\Localization;

use Carbon\CarbonInterface;

class DateFormatter
{
    public function date(CarbonInterface $date): string
    {
        return $date->locale(app()->getLocale())
            ->translatedFormat(
                config('localization.languages.' . app()->getLocale() . '.format.date_format')
            );
    }

    public function time(CarbonInterface $date): string
    {
        return $date->locale(app()->getLocale())
            ->translatedFormat(
                config('localization.languages.' . app()->getLocale() . '.format.time_format')
            );
    }
}
