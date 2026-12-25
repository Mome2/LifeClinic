<div>
    @if (session('status'))
        <div role="status" class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-[#102741]">{{ $pageTitle }}</h1>

        @if ($can['create'])
            <button type="button" wire:click="openCreate"
                class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i>
                {{ __('crud.add') }}
            </button>
        @endif
    </div>

    <div class="mb-4 flex flex-wrap items-center gap-3">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('crud.search') }}"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 read-only:bg-slate-50 disabled:bg-slate-50 disabled:text-slate-500 sm:w-72">

        @if ($hasTrash)
            <select wire:model.live="trashed" aria-label="{{ __('crud.filter.label') }}" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 read-only:bg-slate-50 disabled:bg-slate-50 disabled:text-slate-500 sm:w-48">
                <option value="active">{{ __('crud.filter.active') }}</option>
                <option value="trashed">{{ __('crud.filter.trashed') }}</option>
                <option value="all">{{ __('crud.filter.all') }}</option>
            </select>
        @endif
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                <tr>
                    @foreach ($headings as $heading)
                        <th scope="col" class="px-4 py-3 text-start">{{ $heading }}</th>
                    @endforeach
                    <th scope="col" class="px-4 py-3 text-end">{{ __('crud.actions') }}</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($rows as $row)
                    <tr wire:key="row-{{ $row['id'] }}" @class(['opacity-60' => $row['trashed']])>
                        @foreach ($row['cells'] as $cell)
                            <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ $cell }}</td>
                        @endforeach

                        <td class="whitespace-nowrap px-4 py-3 text-end">
                            <div class="inline-flex items-center gap-1">
                                @if ($row['detailUrl'])
                                    <a href="{{ $row['detailUrl'] }}" wire:navigate
                                        title="{{ __('crud.action.open') }}" aria-label="{{ __('crud.action.open') }}"
                                        class="flex size-8 items-center justify-center rounded-lg text-teal-700 transition hover:bg-teal-50">
                                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    </a>
                                @endif

                                @if ($row['can']['view'])
                                    <button type="button" wire:click="openView({{ $row['id'] }})"
                                        title="{{ __('crud.action.view') }}" aria-label="{{ __('crud.action.view') }}"
                                        class="flex size-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-[#102741]">
                                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                    </button>
                                @endif

                                @if ($row['can']['update'])
                                    <button type="button" wire:click="openEdit({{ $row['id'] }})"
                                        title="{{ __('crud.action.edit') }}" aria-label="{{ __('crud.action.edit') }}"
                                        class="flex size-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-teal-50 hover:text-teal-700">
                                        <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                    </button>
                                @endif

                                @if ($row['can']['delete'])
                                    <button type="button" wire:click="askConfirm('delete', {{ $row['id'] }})"
                                        title="{{ __('crud.action.delete') }}" aria-label="{{ __('crud.action.delete') }}"
                                        class="flex size-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-red-50 hover:text-red-600">
                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                    </button>
                                @endif

                                @if ($row['can']['restore'])
                                    <button type="button" wire:click="askConfirm('restore', {{ $row['id'] }})"
                                        title="{{ __('crud.action.restore') }}" aria-label="{{ __('crud.action.restore') }}"
                                        class="flex size-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-teal-50 hover:text-teal-700">
                                        <i class="fa-solid fa-trash-arrow-up" aria-hidden="true"></i>
                                    </button>
                                @endif

                                @if ($row['can']['forceDelete'])
                                    <button type="button" wire:click="askConfirm('forceDelete', {{ $row['id'] }})"
                                        title="{{ __('crud.action.forceDelete') }}"
                                        aria-label="{{ __('crud.action.forceDelete') }}"
                                        class="flex size-8 items-center justify-center rounded-lg text-red-500 transition hover:bg-red-50 hover:text-red-700">
                                        <i class="fa-solid fa-ban" aria-hidden="true"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($headings) + 1 }}" class="px-4 py-10 text-center text-slate-500">
                            {{ __('crud.empty') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $rows->links() }}
    </div>

    {{-- Add / view / edit --}}
    <x-ui.modal :show="$showForm" :title="$modalTitle" close="closeForm">
        <form wire:submit="save" class="space-y-6">
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($fieldList as $field)
                    <x-form.field :field="$field" :readonly="$readonly" wire:key="field-{{ $field['key'] }}" />
                @endforeach
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                <button type="button" wire:click="closeForm"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    {{ __('crud.close') }}
                </button>

                @unless ($readonly)
                    <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="rounded-lg bg-teal-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 disabled:opacity-60">
                        {{ __('crud.save') }}
                    </button>
                @endunless
            </div>
        </form>
    </x-ui.modal>

    {{-- Delete / restore / force delete --}}
    <x-ui.confirm :show="$showConfirm" :message="$confirmMessage" :tone="$confirmTone" />
</div>
