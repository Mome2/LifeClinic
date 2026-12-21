<header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white px-4 sm:px-6">
    <button type="button" @click="drawer = true" aria-label="{{ __('app.nav.open_menu') }}"
        class="flex size-9 items-center justify-center rounded-lg border border-slate-200 text-[#102741] hover:bg-slate-50 lg:hidden">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
    </button>

    <button type="button" @click="collapsed = ! collapsed" aria-label="{{ __('app.nav.toggle_sidebar') }}"
        class="hidden size-9 items-center justify-center rounded-lg border border-slate-200 text-[#102741] hover:bg-slate-50 lg:flex">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
    </button>

    <div class="ms-auto flex items-center gap-3">
        <button type="button" title="{{ __('app.nav.info') }}"
            class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
            <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
        </button>

        <x-locale-switcher />

        <form method="POST" action="{{ $logoutUrl }}">
            @csrf

            <button type="submit" title="{{ __('public.nav.employee_logout_hint') }}"
                class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">
                <i class="fa-solid fa-right-from-bracket text-xs rtl:rotate-180" aria-hidden="true"></i>
                <span class="hidden sm:inline">{{ __('public.nav.employee_logout') }}</span>
            </button>
        </form>
    </div>
</header>
