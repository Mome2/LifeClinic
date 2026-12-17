@php
    $currentLocale = app()->getLocale();
    $targetLocale = $currentLocale === 'ar' ? 'en' : 'ar';
    $targetLang = config("localization.languages.{$targetLocale}");

    $navItems = [
        ['route' => 'localized.home', 'label' => __('public.nav.home')],
        ['route' => 'localized.pages.services', 'label' => __('public.nav.services')],
        ['route' => 'localized.pages.about', 'label' => __('public.nav.about')],
        //['route' => 'localized.pages.doctors', 'label' => __('public.nav.doctors')],
        //['route' => 'localized.pages.prices', 'label' => __('public.nav.prices')],
        ['route' => 'localized.pages.gallery', 'label' => __('public.nav.gallery')],
        ['route' => 'localized.pages.contact', 'label' => __('public.nav.contact')],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
        {{-- Brand Logo --}}
        <a href="{{ route('localized.home', ['locale' => $currentLocale]) }}" class="flex items-center gap-3">
            <img src="{{ asset('lifeclinic-mark.svg') }}" alt="Life Clinic" class="h-9 w-9">
            <div>
                <span class="block text-lg font-bold tracking-tight text-[#102741]">
                    {{ __('public.brand.name') }}
                </span>
                <span class="block text-xs font-medium text-teal-600">
                    {{ __('public.brand.tagline') }}
                </span>
            </div>
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden items-center gap-6 lg:flex">
            @foreach ($navItems as $item)
                @php
                    $isActive =
                        request()->routeIs($item['route']) ||
                        ($item['route'] === 'localized.home' && request()->routeIs('localized.pages.home'));
                @endphp
                <a href="{{ route($item['route'], ['locale' => $currentLocale]) }}"
                    class="{{ $isActive ? 'text-teal-600 font-semibold' : 'text-slate-600 hover:text-[#102741]' }} text-sm font-medium transition">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Actions: Language Switcher + Employee Login --}}
        <div class="hidden items-center gap-3 lg:flex">
            {{-- Language Switcher --}}
            <x-locale-switcher />

            {{-- Employees Only System Login --}}
            @guest
                <a href="{{ route('localized.login', ['locale' => $currentLocale]) }}"
                    title="{{ __('public.nav.employee_login_hint') }}"
                    class="shadow-xs inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-teal-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                    <span>{{ __('public.nav.employee_login') }}</span>
                </a>
            @endguest
            @auth
                <form method="POST" action="{{ route('localized.logout', ['locale' => $currentLocale]) }}"
                    class="inline-flex">
                    @csrf
                    <button type="submit" title="{{ __('public.nav.employee_logout_hint') }}"
                        class="shadow-xs inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                        <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                            stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        <span>{{ __('public.nav.employee_logout') }}</span>
                    </button>
                </form>
            @endauth
        </div>

        {{-- Mobile Menu Toggle --}}
        <button type="button" id="mobile-menu-btn"
            class="inline-flex items-center justify-center rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
            aria-label="Toggle Menu">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>
    </div>

    {{-- Mobile Dropdown --}}
    <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white px-4 py-4 lg:hidden">
        <div class="flex flex-col gap-2">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route'], ['locale' => $currentLocale]) }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    {{ $item['label'] }}
                </a>
            @endforeach

            <hr class="my-2 border-slate-200">

            <div class="flex flex-wrap items-center gap-2 pt-1">
                @guest
                    <a href="{{ route('localized.login', ['locale' => $currentLocale]) }}"
                        class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-center text-sm font-semibold text-white transition hover:bg-teal-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <span>{{ __('public.nav.employee_login') }}</span>
                    </a>
                @endguest
                {{-- Language Switcher --}}
                <x-locale-switcher />
            </div>
        </div>
    </div>
</header>

@push('scripts')
    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
    </script>
@endpush
