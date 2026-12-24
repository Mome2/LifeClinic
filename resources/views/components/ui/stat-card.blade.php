@props(['label', 'value', 'icon'])

<div {{ $attributes->class('flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm') }}>
    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
        <i class="{{ $icon }}" aria-hidden="true"></i>
    </span>

    <div class="min-w-0">
        <p class="truncate text-sm text-slate-500">{{ $label }}</p>
        <p class="text-2xl font-bold text-[#102741]">{{ $value }}</p>
    </div>
</div>
