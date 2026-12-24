<!doctype html>

<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}" class="scroll-smooth">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=0.95">
        <meta name="theme-color" content="#102741">
        <title>{{ __('public.brand.name') }}</title>
        <meta name="description" content="{{ __('public.brand.description') }}">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ __('public.brand.name') }}">
        <meta property="og:description" content="{{ __('public.brand.description') }}">
        <meta property="og:locale" content="{{ app()->isLocale('ar') ? 'ar_EG' : 'en_US' }}">
        <link rel="icon" type="image/svg+xml" href="{{ asset('lifeclinic-mark.svg') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="min-h-screen cursor-default bg-white text-[15px] leading-7 text-[#17283a] antialiased">
        @yield('content')
    </body>

</html>
