<div {{ $attributes }}>
    <header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ $homeUrl }}" class="flex items-center gap-3">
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
            <nav class="hidden items-center gap-6 lg:flex" aria-label="{{ __('public.nav.main_navigation') }}">
                @foreach ($navItems as $item)
                    <a href="{{ $item['url'] }}" @class([
                        'text-sm font-medium transition',
                        'font-semibold text-teal-600' => $item['active'],
                        'text-slate-600 hover:text-[#102741]' => !$item['active'],
                    ])
                        @if ($item['active']) aria-current="page" @endif>

                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="hidden items-center gap-3 lg:flex">
                <x-locale-switcher />
                @guest
                    <a href="{{ $loginUrl }}" title="{{ __('public.nav.employee_login_hint') }}"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-[#102741] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1b3b60]">

                        <i class="fa-solid fa-lock text-xs" aria-hidden="true"></i>

                        <span>{{ __('public.nav.employee_login') }}</span>
                    </a>
                @endguest
                @auth
                    <form method="POST" action="{{ $logoutUrl }}">
                        @csrf

                        <button type="submit" title="{{ __('public.nav.employee_logout_hint') }}"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">

                            <i class="fa-solid fa-right-from-bracket text-xs" aria-hidden="true"></i>

                            <span>{{ __('public.nav.employee_logout') }}</span>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </header>
</div>
