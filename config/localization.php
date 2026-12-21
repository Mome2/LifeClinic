<?php

return [
    'languages' => [
        'en' => [
            'name' => 'English',
            'native_name' => 'English',
            'direction' => 'ltr',
            'flag' => 'images/flags/usa.svg',
            'currency_symbol' => 'EGP',
            'number_locale' => 'en_US',
            'digits' => 'western',
        ],
        'ar' => [
            'name' => 'Arabic',
            'native_name' => 'العربية',
            'direction' => 'rtl',
            'flag' => 'images/flags/eg.svg',
            'currency_symbol' => 'ج.م',
            'number_locale' => 'ar_EG',
            'digits' => 'arabic_indic',
        ],
    ],
    'cookie' => [
        'name' => 'lifeclinic_locale',
        'lifetime' => 525600,
        'http_only' => true,
        'same_site' => 'lax',
        'secure' => null,
    ],
];
