<div class="mx-auto max-w-3xl space-y-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-[#102741]">{{ __('pages.my_attendance') }}</h1>
        <p class="mt-1 text-sm text-slate-500">{{ __('my.location_hint') }}</p>

        <div class="mt-6 flex flex-wrap items-center gap-4">
            <span class="rounded-full bg-slate-100 px-4 py-1.5 text-sm font-semibold text-slate-700">
                {{ $statusLabel }}
            </span>

            @if ($canCheckIn)
                <button type="button" x-on:click="navigator.geolocation.getCurrentPosition(p => $wire.checkIn(p.coords.latitude, p.coords.longitude, p.coords.accuracy), () => $wire.locationDenied())"
                    class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                    <i class="fa-solid fa-right-to-bracket rtl:rotate-180" aria-hidden="true"></i>
                    {{ __('my.check_in') }}
                </button>
            @endif

            @if ($canCheckOut)
                <button type="button" x-on:click="navigator.geolocation.getCurrentPosition(p => $wire.checkOut(p.coords.latitude, p.coords.longitude, p.coords.accuracy), () => $wire.locationDenied())"
                    class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">
                    <i class="fa-solid fa-right-from-bracket rtl:rotate-180" aria-hidden="true"></i>
                    {{ __('my.check_out') }}
                </button>
            @endif
        </div>

        @if ($message !== '')
            <p role="alert" class="mt-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ $message }}</p>
        @endif
        @error('location')
            <p role="alert" class="mt-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <h2 class="border-b border-slate-200 px-6 py-4 text-base font-bold text-[#102741]">{{ __('my.history') }}</h2>

        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                <tr>
                    <th scope="col" class="px-6 py-3 text-start">{{ __('my.col.date') }}</th>
                    <th scope="col" class="px-6 py-3 text-start">{{ __('my.col.in') }}</th>
                    <th scope="col" class="px-6 py-3 text-start">{{ __('my.col.out') }}</th>
                    <th scope="col" class="px-6 py-3 text-start">{{ __('my.col.method') }}</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($history as $item)
                    <tr wire:key="history-{{ $loop->index }}">
                        <td class="px-6 py-3">{{ $item['date'] }}</td>
                        <td class="px-6 py-3">{{ $item['in'] }}</td>
                        <td class="px-6 py-3">{{ $item['out'] }}</td>
                        <td class="px-6 py-3">{{ $item['method'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-slate-500">{{ __('crud.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
