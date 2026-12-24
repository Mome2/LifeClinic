<div>
    @if ($visible)
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <label for="branch-filter" class="flex items-center gap-2 text-sm font-medium text-slate-600">
                <i class="fa-solid fa-code-branch text-xs" aria-hidden="true"></i>
                {{ __('crud.branch') }}
            </label>

            <select id="branch-filter" wire:model.live="branchId"
                class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm text-slate-700 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20">
                <option value="">{{ __('crud.all_branches') }}</option>
                @foreach ($branches as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
        </div>
    @endif
</div>
