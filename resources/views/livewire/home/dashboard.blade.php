<section>
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <h2 class="text-lg font-bold text-[#102741]">{{ $heading }}</h2>
        <label class="text-sm font-semibold text-slate-600">
            {{ __('home.chart.range') }}
            <select wire:model.live="range" class="ms-2 rounded-lg border border-slate-300 bg-white px-3 py-2">
                <option value="7">{{ __('home.chart.last_7_days') }}</option>
                <option value="30">{{ __('home.chart.last_30_days') }}</option>
            </select>
        </label>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <x-ui.stat-card :label="$stat['label']" :value="$stat['value']" :icon="$stat['icon']"
                wire:key="stat-{{ $loop->index }}" />
        @endforeach
    </div>

    <div class="mt-6 grid gap-4 xl:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="mb-4 font-bold text-[#102741]">{{ __('home.chart.visits') }}</h3>
            <div class="flex h-48 items-end gap-1 border-b border-slate-200 px-1">
                @foreach ($charts['daily'] as $day)
                    <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2" title="{{ $day['visits'] }}">
                        <span class="text-[10px] text-slate-500">{{ $day['visits'] }}</span>
                        <div class="w-full rounded-t bg-teal-500" style="height: {{ max(3, $day['visit_percent']) }}%"></div>
                        <span class="truncate text-[10px] text-slate-500">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="mb-4 font-bold text-[#102741]">{{ __('home.chart.collections') }}</h3>
            <div class="flex h-48 items-end gap-1 border-b border-slate-200 px-1">
                @foreach ($charts['daily'] as $day)
                    <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2" title="{{ number_format($day['payments'], 2) }}">
                        <span class="text-[10px] text-slate-500">{{ number_format($day['payments'], 0) }}</span>
                        <div class="w-full rounded-t bg-indigo-500" style="height: {{ max(3, $day['payment_percent']) }}%"></div>
                        <span class="truncate text-[10px] text-slate-500">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2">
            <h3 class="mb-4 font-bold text-[#102741]">{{ __('home.chart.patient_sources') }}</h3>
            @forelse ($charts['origins'] as $origin)
                <div class="mb-3 grid grid-cols-[minmax(8rem,1fr)_3fr_auto] items-center gap-3 text-sm">
                    <span class="truncate text-slate-600">{{ $origin['label'] }}</span>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-teal-500" style="width: {{ $origin['percent'] }}%"></div>
                    </div>
                    <span class="font-semibold text-slate-700">{{ $origin['total'] }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">{{ __('crud.empty') }}</p>
            @endforelse
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2">
            <h3 class="mb-4 font-bold text-[#102741]">{{ __('home.chart.visit_statuses') }}</h3>
            @forelse ($charts['visit_statuses'] as $status => $total)
                <div class="mb-3 grid grid-cols-[minmax(8rem,1fr)_3fr_auto] items-center gap-3 text-sm">
                    <span class="truncate text-slate-600">{{ __("care.status.{$status}") }}</span>
                    <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-indigo-500" style="width: {{ max(3, $total / max(1, $charts['visit_statuses']->max()) * 100) }}%"></div>
                    </div>
                    <span class="font-semibold text-slate-700">{{ $total }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">{{ __('crud.empty') }}</p>
            @endforelse
        </section>
    </div>
</section>
