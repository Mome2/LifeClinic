<?php
//config/localization.php
return [

    /*
    |--------------------------------------------------------------------------
    | Supported Languages
    |--------------------------------------------------------------------------
    |
    | Register every language supported by LifeClinic here.
    | The array key is the locale code used by Laravel and in your URLs.
    |
    | To add another language:
    | 1. Add its JSON translation file inside the lang directory.
    | 2. Register its metadata here.
    |
    */

    'languages' => [

        'en' => [
            'name' => 'English',
            'native_name' => 'English',

            // Text direction: ltr (left-to-right) or rtl (right-to-left).
            'direction' => 'ltr',

            // Path relative to the public directory.
            // Example: public/images/flags/usa.svg
            'flag' => 'images/flags/usa.svg',

            'format' => [

                // Locale used for localized number formatting.
                'number_locale' => 'en_US',

                // western = 0, 1, 2 | arabic_indic = ٠, ١, ٢
                'digits' => 'western',

                // PHP date format.
                // M d, Y = Dec 10, 2026
                'date_format' => 'M d, Y',

                // PHP time format.
                // h:i A = 08:30 AM | H:i = 20:30
                'time_format' => 'h:i A',

            ],
        ],

        'ar' => [
            'name' => 'Arabic',
            'native_name' => 'العربية',

            'direction' => 'rtl',

            // Example: public/images/flags/egypt.svg
            'flag' => 'images/flags/eg.svg',

            'format' => [

                'number_locale' => 'ar_EG',

                'digits' => 'arabic_indic',

                // d/m/Y = 10/12/2026
                'date_format' => 'd/m/Y',

                // h:i A = 08:30 AM
                'time_format' => 'h:i A',

            ],
        ],
    ],


    /*
    |--------------------------------------------------------------------------
    | URL Localization
    |--------------------------------------------------------------------------
    |
    | Controls how localized URLs are handled.
    |
    | enabled:
    | Enables automatic locale-aware URL handling.
    |
    | prefix:
    | Adds the locale to URLs, such as /en/dashboard or /ar/dashboard.
    |
    | hide_default_locale:
    | false: /en/dashboard and /ar/dashboard
    | true:  /dashboard for the default language, /ar/dashboard for Arabic.
    |
    | This does NOT require you to manually define separate en/ar routes.
    | The localization routing implementation can register and handle them.
    |
    */

    'url' => [
        'enabled' => true,
        'prefix' => true,
        'hide_default_locale' => false,
    ],


    /*
    |--------------------------------------------------------------------------
    | Language Preference Cookie
    |--------------------------------------------------------------------------
    |
    | Stores a guest's selected language between visits.
    | Authenticated users' permanent preference is stored in the database.
    |
    */

    'cookie' => [

        'name' => 'lifeclinic_locale',

        // Cookie lifetime in minutes: 525600 = 1 year.
        'lifetime' => 525600,

        // Prevent JavaScript from accessing the cookie.
        'http_only' => true,

        // Controls when the browser sends the cookie with cross-site requests.
        'same_site' => 'lax',

        // null lets Laravel determine this from the request configuration.
        'secure' => null,

    ],


    /*
    |--------------------------------------------------------------------------
    | Translation Files
    |--------------------------------------------------------------------------
    |
    | LifeClinic uses Laravel JSON translation files.
    | No database translation table is required.
    |
    */

    'translations' => [

        // Laravel's language directory.
        'directory' => lang_path(),

        'format' => 'json',

        // Cache translations in production for better performance.
        'cache' => true,

        // Log missing translation keys only in the specified environment.
        'missing_key_logging' => true,
        'missing_key_logging_environment' => 'local',

    ],


    /*
    |--------------------------------------------------------------------------
    | Currency Formatting
    |--------------------------------------------------------------------------
    |
    | LifeClinic uses EGP as its fixed currency.
    | Language changes affect display formatting, not the currency itself.
    |
    */

    'currency' => [

        'code' => 'EGP',
        'symbol' => 'ج.م',
        'decimal_places' => 2,

    ],

];
