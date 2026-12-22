<div>
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-2 sm:px-6">
        <div class="flex items-center gap-4">
            @if ($img)
                <img src="{{ $img }}" alt="{{ $name }}"
                    class="h-12 w-12 rounded-full border border-gray-200 object-cover" />
            @else
                <div
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-[#102741] text-sm font-bold text-white">
                    {{ mb_substr($name, 0, 1) }}
                </div>
            @endif
            <div>
                <h1 class="text-2xl font-bold text-[#102741]">
                    {{ __('Welcome, :name', ['name' => $name]) }}
                </h1>

                <p class="mt-1 text-teal-600">{{ $position }}</p>
            </div>
        </div>

        {{-- Becomes a live Livewire component in the attendance step --}}
        <div class="flex items-center gap-3">
            <span class="hidden rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600 sm:inline">
                {{ __('app.attendance.not_checked_in') }}
            </span>

            <button type="button" disabled
                class="rounded-lg bg-emerald-600 px-4 py-1.5 text-sm font-semibold text-white opacity-60">
                {{ __('app.attendance.check_in') }}
            </button>
        </div>
    </div>
    <nav aria-label="{{ __('app.breadcrumb.label') }}" class="px-4 py-2 sm:px-6">
        <ol class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @foreach ($crumbs as $crumb)
                <li class="flex items-center gap-2">
                    @if (!$loop->first)
                        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400 rtl:rotate-180"
                            aria-hidden="true"></i>
                    @endif

                    @if ($crumb['url'])
                        <a href="{{ $crumb['url'] }}" wire:navigate class="transition hover:text-[#102741]">
                            {{ $crumb['label'] }}
                        </a>
                    @else
                        <span @class(['font-semibold text-[#102741]' => $loop->last])>{{ $crumb['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
</div>
