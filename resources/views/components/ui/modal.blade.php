@props(['show' => false, 'title' => '', 'close' => 'closeForm', 'size' => 'max-w-3xl'])

@if ($show)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true"
        wire:keydown.escape.window="{{ $close }}">
        <div class="max-h-[90vh] w-full {{ $size }} overflow-y-auto rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                <h2 class="text-lg font-bold text-[#102741]">{{ $title }}</h2>

                <button type="button" wire:click="{{ $close }}" aria-label="{{ __('crud.close') }}"
                    class="flex size-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>

            <div class="p-6">
                {{ $slot }}
            </div>
        </div>
    </div>
@endif
