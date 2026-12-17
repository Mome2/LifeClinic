<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\Localization\LocaleManager;

class SwitchLocaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(LocaleManager $localeManager): array
    {
        return [
            'locale' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($localeManager) {
                    if (! $localeManager->isSupported($value)) {
                        $fail('The selected locale is not supported.');
                    }
                },
            ],
        ];
    }
}
