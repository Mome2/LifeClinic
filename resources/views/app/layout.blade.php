<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}" class="scroll-smooth">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#102741">
        <title>{{ $title ?? __('public.brand.name') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('lifeclinic-mark.svg') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="min-h-screen bg-slate-50 text-[15px] leading-7 text-[#17283a] antialiased">
        {{-- Step 2: header (logo, nav, user, tabs) goes here --}}
        @include('app.partials.header')
        <main>
            {{ $slot }}
        </main>
    </body>

</html>
