@php
    $locale = app()->getLocale();
    $user = auth()->user();
    $tabs = collect(config('dashboard.tabs'))->filter(fn($tab, $key) => $user->can('view-tab', $key));
@endphp

<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-full px-4 sm:px-6 lg:px-8">

        {{-- Logo: circle with a flat bottom --}}
        <a href="{{ route('localized.dashboard', ['locale' => $locale]) }}" wire:navigate
            class="relative z-10 block h-[170px] w-[200px] shrink-0 overflow-hidden">
            <span class="flex size-[200px] items-center justify-center rounded-full bg-[#102741]">
                <img src="{{ asset('lifeclinic-mark3.svg') }}" alt="Life Clinic" class="size-28">
            </span>
        </a>

        {{-- Four lines = top border, two dividers, bottom border. They start behind the logo. --}}
        <div
            class="relative z-0 -ms-[100px] flex h-[170px] min-w-0 flex-1 flex-col divide-y divide-slate-300 border-y border-slate-300">

            {{-- 1. Nav --}}
            <div class="flex h-10 items-center justify-end gap-2 pe-2 ps-[7.5rem]">
                <button type="button" title="{{ __('dashboard.info') }}"
                    class="flex size-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                    <i class="fa-solid fa-bell" aria-hidden="true"></i>
                </button>

                <form method="POST" action="{{ route('localized.logout', ['locale' => $locale]) }}">
                    @csrf
                    <button type="submit" title="{{ __('public.nav.employee_logout') }}"
                        class="flex cursor-pointer items-center gap-1.5 rounded-lg bg-red-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-red-700">
                        <i class="fa-solid fa-right-from-bracket rtl:rotate-180" aria-hidden="true"></i>
                        <span class="hidden sm:inline">{{ __('public.nav.employee_logout') }}</span>
                    </button>
                </form>
            </div>

            {{-- 2. Logged-in user (biggest section) --}}
            <div class="flex flex-1 items-center justify-between gap-4 pe-2 ps-[7.5rem]">
                <div class="flex min-w-0 items-center gap-3">
                    <div
                        class="flex size-12 shrink-0 items-center justify-center rounded-full bg-teal-600 text-lg font-bold text-white">
                        {{ mb_substr($user->localized_name, 0, 1) }}
                    </div>
                    <div class="min-w-0 leading-tight">
                        <p class="truncate text-lg font-bold text-[#102741]">
                            {{ __('Welcome, :name', ['name' => $user->localized_name]) }}</p>
                        <p class="truncate text-sm text-teal-600">
                            {{ $user->localized_postion }}</p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-3">
                    <span
                        class="hidden rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600 sm:inline">
                        {{ __('dashboard.attendance.not_checked_in') }}
                    </span>
                    {{-- Becomes live in the attendance step --}}
                    <button type="button" disabled
                        class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white opacity-60">
                        {{ __('dashboard.attendance.check_in') }}
                    </button>
                </div>
            </div>

            {{-- 3. Tabs --}}
            <nav class="flex h-11 items-stretch gap-1 overflow-x-auto pe-2 ps-[7.5rem]" aria-label="Tabs">
                @foreach ($tabs as $key => $tab)
                    <a href="{{ route($tab['route'], ['locale' => $locale]) }}" wire:navigate
                        @class([
                            'flex items-center whitespace-nowrap border-b-2 px-4 text-sm transition',
                            'border-teal-600 font-semibold text-teal-700' => request()->routeIs(
                                $tab['route']),
                            'border-transparent font-medium text-slate-600 hover:text-[#102741]' => !request()->routeIs(
                                $tab['route']),
                        ])>
                        {{ __("dashboard.tabs.{$key}") }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>
</header>
