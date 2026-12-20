<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}" class="scroll-smooth">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#102741">
        <title>@yield('title', __('public.meta.title'))</title>
        <meta name="description" content="@yield('meta_description', __('public.meta.description'))">
        <meta property="og:type" content="website">
        <meta property="og:title" content="@yield('title', __('public.meta.title'))">
        <meta property="og:description" content="@yield('meta_description', __('public.meta.description'))">
        <meta property="og:locale" content="{{ app()->isLocale('ar') ? 'ar_EG' : 'en_US' }}">
        <link rel="icon" type="image/svg+xml" href="{{ asset('lifeclinic-mark.svg') }}">
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body
        class="flex min-h-screen cursor-default flex-col bg-slate-50 text-[15px] leading-7 text-[#17283a] antialiased">
        <x-public-header />

        <main class="flex-1">
            @yield('content')
        </main>

        <x-public-footer />
        @stack('scripts')
    </body>

</html>
