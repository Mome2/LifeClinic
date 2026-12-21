<div class="contents">
    {{-- Dark overlay behind the phone drawer --}}
    <div @click="drawer = false" :class="drawer && 'max-lg:block'" class="fixed inset-0 z-30 hidden bg-black/40">
    </div>

    <aside data-state="expanded" data-drawer="closed" :data-state="collapsed ? 'collapsed' : 'expanded'"
        :data-drawer="drawer ? 'open' : 'closed'"
        class="group/sidebar z-40 flex w-64 shrink-0 flex-col bg-[#102741] text-slate-200 transition-all duration-300 max-lg:fixed max-lg:inset-y-0 max-lg:start-0 max-lg:data-[drawer=closed]:-translate-x-full lg:sticky lg:top-0 lg:h-screen lg:self-start lg:data-[state=collapsed]:w-[4.5rem] max-lg:data-[drawer=closed]:rtl:translate-x-full">

        {{-- Logo: circle with a flat bottom --}}
        <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/10 pe-3 ps-3">
            <a href="{{ $homeUrl }}" wire:navigate class="flex min-w-0 flex-1 items-center gap-3">
                <span class="block h-12 w-14 shrink-0 overflow-hidden">
                    <span class="flex size-14 items-center justify-center rounded-full bg-white/10">
                        <img src="{{ asset('lifeclinic-mark3.svg') }}" alt="Life Clinic" class="size-8">
                    </span>
                </span>
                <span class="truncate text-lg font-bold text-white lg:group-data-[state=collapsed]/sidebar:hidden">
                    {{ __('public.brand.name') }}
                </span>
            </a>

            <button type="button" @click="drawer = false" aria-label="{{ __('app.nav.close_menu') }}"
                class="flex size-8 items-center justify-center rounded-lg text-slate-300 hover:bg-white/10 lg:hidden">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto p-3" aria-label="{{ __('app.menu.main') }}">
            @foreach ($items as $item)
                @if ($item['children'])
                    <details class="group/item" {{ $item['active'] ? 'open' : '' }}>
                        <summary @click="if (collapsed) { $event.preventDefault(); collapsed = false; }"
                            title="{{ $item['label'] }}"
                            class="flex cursor-pointer list-none items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white [&::-webkit-details-marker]:hidden">
                            <i class="{{ $item['icon'] }} w-5 shrink-0 text-center" aria-hidden="true"></i>
                            <span
                                class="flex-1 truncate lg:group-data-[state=collapsed]/sidebar:hidden">{{ $item['label'] }}</span>
                            <i class="fa-solid fa-chevron-down text-xs transition group-open/item:rotate-180 lg:group-data-[state=collapsed]/sidebar:hidden"
                                aria-hidden="true"></i>
                        </summary>

                        <div class="mt-1 space-y-1 ps-8 lg:group-data-[state=collapsed]/sidebar:hidden">
                            @foreach ($item['children'] as $child)
                                <a href="{{ $child['url'] }}" wire:navigate @class([
                                    'block truncate rounded-lg px-3 py-1.5 text-sm transition',
                                    'bg-teal-600 font-semibold text-white' => $child['active'],
                                    'text-slate-300 hover:bg-white/10 hover:text-white' => !$child['active'],
                                ])
                                    @if ($child['active']) aria-current="page" @endif>
                                    {{ $child['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </details>
                @else
                    <a href="{{ $item['url'] }}" wire:navigate title="{{ $item['label'] }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition',
                            'bg-teal-600 text-white' => $item['active'],
                            'text-slate-300 hover:bg-white/10 hover:text-white' => !$item['active'],
                        ]) @if ($item['active']) aria-current="page" @endif>
                        <i class="{{ $item['icon'] }} w-5 shrink-0 text-center" aria-hidden="true"></i>
                        <span
                            class="truncate lg:group-data-[state=collapsed]/sidebar:hidden">{{ $item['label'] }}</span>
                    </a>
                @endif
            @endforeach
        </nav>
    </aside>
</div>
