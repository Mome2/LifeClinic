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
        <div x-data="{ collapsed: $persist(false).as('app-sidebar-collapsed'), drawer: false }" class="flex min-h-screen">
            <x-app-sidebar />

            <div class="flex min-w-0 flex-1 flex-col">
                <x-app-topbar />
                <x-app-subbar />

                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    <livewire:shared.branch-selector />
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>

</html>
