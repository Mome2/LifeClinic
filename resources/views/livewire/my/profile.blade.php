<div class="mx-auto max-w-3xl space-y-6">
    @if (session('status'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <div class="flex items-center gap-4">
        @if ($photoUrl)
            <img src="{{ $photoUrl }}" alt="{{ $name }}"
                class="size-16 rounded-full border border-slate-200 object-cover">
        @else
            <span class="flex size-16 items-center justify-center rounded-full bg-[#102741] text-xl font-bold text-white">
                {{ mb_substr($name, 0, 1) }}
            </span>
        @endif

        <div>
            <h1 class="text-2xl font-bold text-[#102741]">{{ $name }}</h1>
            <p class="text-teal-600">{{ $position }}</p>
        </div>
    </div>

    <form wire:submit="save" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <label for="photo" class="mb-1.5 block text-sm font-semibold text-[#102741]">{{ __('my.profile.photo') }}</label>
            <input id="photo" type="file" wire:model="photo" accept="image/*"
                class="block w-full text-sm text-slate-600 file:me-4 file:rounded-lg file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-slate-200">
            @error('photo')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="whatsapp_phone" class="mb-1.5 block text-sm font-semibold text-[#102741]">{{ __('my.profile.whatsapp') }}</label>
                <input id="whatsapp_phone" type="tel" dir="ltr" wire:model="whatsapp_phone" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 read-only:bg-slate-50 disabled:bg-slate-50 disabled:text-slate-500">
                @error('whatsapp_phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="locale" class="mb-1.5 block text-sm font-semibold text-[#102741]">{{ __('my.profile.language') }}</label>
                <select id="locale" wire:model="locale" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 read-only:bg-slate-50 disabled:bg-slate-50 disabled:text-slate-500">
                    @foreach ($languages as $code => $label)
                        <option value="{{ $code }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="bio_ar" class="mb-1.5 block text-sm font-semibold text-[#102741]">{{ __('my.profile.bio_ar') }}</label>
            <textarea id="bio_ar" rows="3" wire:model="bio_ar" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 read-only:bg-slate-50 disabled:bg-slate-50 disabled:text-slate-500"></textarea>
        </div>

        <div>
            <label for="bio_en" class="mb-1.5 block text-sm font-semibold text-[#102741]">{{ __('my.profile.bio_en') }}</label>
            <textarea id="bio_en" rows="3" dir="ltr" wire:model="bio_en" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 read-only:bg-slate-50 disabled:bg-slate-50 disabled:text-slate-500"></textarea>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
            <a href="{{ $passwordUrl }}" wire:navigate class="text-sm font-semibold text-teal-700 hover:underline">
                {{ __('my.profile.change_password') }}
            </a>

            <button type="submit" wire:loading.attr="disabled" wire:target="save"
                class="rounded-lg bg-teal-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 disabled:opacity-60">
                {{ __('crud.save') }}
            </button>
        </div>
    </form>
</div>
