<header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white px-4 sm:px-6">
    <button type="button" @click="drawer = true" aria-label="{{ __('app.nav.open_menu') }}"
        class="flex size-9 items-center justify-center rounded-lg border border-slate-200 text-[#102741] hover:bg-slate-50 lg:hidden">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
    </button>

    <div class="ms-auto flex items-center gap-3">
        <button type="button" title="{{ __('app.nav.notifications') }}"
            class="flex size-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
            <i class="fa-solid fa-bell" aria-hidden="true"></i>
        </button>

        <x-locale-switcher />
        <x-account-menu />

    </div>
</header>
