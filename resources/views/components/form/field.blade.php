@props(['field', 'readonly' => false])

<div {{ $attributes->class(['sm:col-span-2' => in_array($field['type'], ['textarea', 'multi-select'], true)]) }}>
    @if ($field['type'] === 'toggle')
        <label class="flex items-center gap-3 pt-7 text-sm font-medium text-slate-700">
            <input type="checkbox" wire:model="form.{{ $field['key'] }}" @disabled($readonly)
                class="size-5 rounded border-slate-300 text-teal-600 focus:ring-teal-600">
            {{ $field['label'] }}
        </label>
    @else
        <label for="f-{{ $field['key'] }}" class="mb-1.5 block text-sm font-semibold text-[#102741]">
            {{ $field['label'] }}
        </label>

        @if ($field['type'] === 'textarea')
            <textarea id="f-{{ $field['key'] }}" rows="3" wire:model="form.{{ $field['key'] }}" @readonly($readonly)
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 read-only:bg-slate-50 disabled:bg-slate-50 disabled:text-slate-500"></textarea>
        @elseif ($field['type'] === 'multi-select')
            <select id="f-{{ $field['key'] }}" wire:model="form.{{ $field['key'] }}" multiple @disabled($readonly)
                class="min-h-32 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 disabled:bg-slate-50 disabled:text-slate-500">
                @foreach ($field['options'] as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-slate-500">{{ __('crud.multi_select_hint') }}</p>
        @elseif ($field['type'] === 'select')
            <select id="f-{{ $field['key'] }}" wire:model="form.{{ $field['key'] }}" @disabled($readonly)
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 read-only:bg-slate-50 disabled:bg-slate-50 disabled:text-slate-500">
                <option value="">—</option>
                @foreach ($field['options'] as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        @else
            <input id="f-{{ $field['key'] }}" type="{{ $field['type'] }}" step="any"
                wire:model="form.{{ $field['key'] }}" @readonly($readonly) class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 read-only:bg-slate-50 disabled:bg-slate-50 disabled:text-slate-500">
        @endif
    @endif

    @error('form.' . $field['key'])
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
