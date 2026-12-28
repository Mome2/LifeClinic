<div {{ $attributes->class('relative inline-flex shrink-0 items-center') }}>
    @guest
        <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" title="{{ __('public.nav.employee_login_hint') }}"
            class="inline-flex items-center gap-1.5 rounded-lg bg-[#102741] px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#1b3b60] lg:px-4 lg:text-sm">
            <i class="fa-solid fa-lock text-xs" aria-hidden="true"></i>
            <span>{{ __('public.nav.employee_login') }}</span>
        </a>
    @endguest

    @auth
        <details class="group relative">
            <summary aria-label="{{ __('public.nav.account') }}"
                class="flex h-9 w-9 cursor-pointer list-none items-center justify-center overflow-hidden rounded-full border border-slate-200 bg-[#102741] text-xs font-bold text-white shadow-sm ring-2 ring-transparent transition hover:border-teal-600/40 hover:ring-teal-500/20 focus:outline-none lg:h-10 lg:w-10 [&::-webkit-details-marker]:hidden">
                @if (request()->user()->preferences?->profilephotourl)
                    <img src="{{ request()->user()->preferences->profilephotourl }}" alt="{{ request()->user()->name }}"
                        class="h-full w-full object-cover">
                @else
                    <span class="flex h-full w-full items-center justify-center text-sm font-bold leading-none text-white">
                        {{ mb_strtoupper(mb_substr(request()->user()->localizedname, 0, 1)) }}
                    </span>
                @endif
            </summary>

            <div
                class="fixed inset-x-3 top-[76px] z-50 rounded-xl border border-slate-200 bg-white p-1.5 text-sm shadow-xl lg:fixed lg:inset-x-auto lg:end-4 lg:top-auto lg:mt-2 lg:w-56 xl:absolute xl:inset-x-auto xl:end-0 xl:top-full">
                <div class="py-1">
                    @if (request()->routeIs('app', 'app.*'))
                        <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}"
                            class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-[#102741] lg:text-sm">
                            <i class="fa-solid fa-globe w-4 text-center text-slate-400" aria-hidden="true"></i>
                            <span>{{ __('public.nav.public_site') }}</span>
                        </a>
                    @else
                        <a href="{{ route('app', ['locale' => app()->getLocale()]) }}"
                            class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-[#102741] lg:text-sm">
                            <i class="fa-solid fa-gauge-high w-4 text-center text-slate-400" aria-hidden="true"></i>
                            <span>{{ __('public.footer.dashboard') }}</span>
                        </a>
                    @endif
                </div>

                <div class="my-1 border-t border-slate-200/80"></div>

                <div class="space-y-0.5 py-0.5">
                    <a href="{{ route('notifications.index', ['locale' => app()->getLocale()]) }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-[#102741] lg:text-sm">
                        <i class="fa-solid fa-bell w-4 text-center text-slate-400" aria-hidden="true"></i>
                        <span>{{ __('app.nav.notifications') }}</span>
                    </a>

                    <a href="{{ route('password.change', ['locale' => app()->getLocale()]) }}"
                        class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-[#102741] lg:text-sm">
                        <i class="fa-solid fa-key w-4 text-center text-slate-400" aria-hidden="true"></i>
                        <span>{{ __('auth.change_password_title') }}</span>
                    </a>

                    <form method="POST" action="{{ route('logout', ['locale' => app()->getLocale()]) }}">
                        @csrf

                        <button type="submit" title="{{ __('public.nav.employee_logout_hint') }}"
                            class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-3 py-2 text-start text-xs font-semibold text-red-600 transition hover:bg-red-50 lg:text-sm">
                            <i class="fa-solid fa-right-from-bracket w-4 text-center rtl:rotate-180" aria-hidden="true"></i>
                            <span>{{ __('public.nav.employee_logout') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </details>
    @endauth
</div>
