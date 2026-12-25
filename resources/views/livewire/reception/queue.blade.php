<section class="space-y-6">
    @if (session('status'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#102741]">{{ __('pages.clinical_queue') }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ __('care.queue_description') }}</p>
        </div>
        <label class="text-sm font-semibold text-slate-700">
            {{ __('care.visit_date') }}
            <input type="date" wire:model.live="date"
                class="mt-1 block rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm">
        </label>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-start">{{ __('care.time') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('crud.field.patient_id') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('crud.field.doctor_id') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('care.visit_type') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('care.room') }}</th>
                    <th class="px-4 py-3 text-start">{{ __('crud.field.status') }}</th>
                    <th class="px-4 py-3 text-end">{{ __('crud.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($visits as $visit)
                    <tr wire:key="visit-{{ $visit->id }}">
                        <td class="whitespace-nowrap px-4 py-3">{{ $visit->scheduled_at?->format('H:i') ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <a class="font-semibold text-teal-700 hover:underline"
                                href="{{ route('app.patients.care', ['locale' => app()->getLocale(), 'patient' => $visit->patient_id]) }}"
                                wire:navigate>
                                {{ $visit->patient?->localized_name }}
                            </a>
                            <div class="text-xs text-slate-500">{{ $visit->patient?->full_phone }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $visit->doctor?->localized_name }}</td>
                        <td class="px-4 py-3">{{ __("care.type.{$visit->visit_type}") }}</td>
                        <td class="px-4 py-3">{{ $visit->room ?: '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                {{ __("care.status.{$visit->status}") }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-end">
                            @if ($visit->status === 'scheduled')
                                <button type="button" wire:click="move({{ $visit->id }}, 'checked_in')"
                                    class="rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-semibold text-white">{{ __('care.check_in') }}</button>
                            @elseif ($visit->status === 'checked_in')
                                <button type="button" wire:click="move({{ $visit->id }}, 'waiting')"
                                    class="rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-semibold text-white">{{ __('care.send_to_waiting') }}</button>
                            @elseif ($visit->status === 'waiting')
                                <div class="inline-flex items-center gap-1">
                                    <input type="text" wire:model="rooms.{{ $visit->id }}" placeholder="{{ __('care.room') }}"
                                        class="w-28 rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                                    <button type="button" wire:click="move({{ $visit->id }}, 'in_session')"
                                        class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white">{{ __('care.start_session') }}</button>
                                </div>
                            @elseif ($visit->status === 'in_session')
                                <a href="{{ route('app.patients.care', ['locale' => app()->getLocale(), 'patient' => $visit->patient_id]) }}"
                                    wire:navigate class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white">{{ __('care.open_clinical_record') }}</a>
                            @endif

                            @if (in_array($visit->status, ['scheduled', 'checked_in', 'waiting'], true))
                                <button type="button" wire:click="move({{ $visit->id }}, 'cancelled')"
                                    wire:confirm="{{ __('care.confirm_cancel') }}"
                                    class="ms-1 rounded-lg px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">{{ __('care.cancel_visit') }}</button>
                                <button type="button" wire:click="move({{ $visit->id }}, 'no_show')"
                                    wire:confirm="{{ __('care.confirm_no_show') }}"
                                    class="ms-1 rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">{{ __('care.mark_no_show') }}</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-slate-500">{{ __('care.no_visits') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
