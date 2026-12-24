@props(['show' => false, 'message' => '', 'tone' => 'danger'])

@if ($show)
    <div class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 p-4" role="alertdialog"
        aria-modal="true" wire:keydown.escape.window="cancelConfirm">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-start gap-4">
                <span @class([
                    'flex size-10 shrink-0 items-center justify-center rounded-full',
                    'bg-red-100 text-red-600' => $tone === 'danger',
                    'bg-teal-100 text-teal-700' => $tone !== 'danger',
                ])>
                    <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                </span>

                <p class="pt-1.5 text-sm leading-6 text-slate-700">{{ $message }}</p>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" wire:click="cancelConfirm"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    {{ __('crud.cancel') }}
                </button>

                <button type="button" wire:click="runConfirmed" wire:loading.attr="disabled" wire:target="runConfirmed"
                    @class([
                        'rounded-lg px-5 py-2 text-sm font-semibold text-white shadow-sm transition disabled:opacity-60',
                        'bg-red-600 hover:bg-red-700' => $tone === 'danger',
                        'bg-teal-600 hover:bg-teal-700' => $tone !== 'danger',
                    ])>
                    {{ __('crud.confirm.yes') }}
                </button>
            </div>
        </div>
    </div>
@endif
