<div {{ $attributes }}>
    <details class="group relative inline-block">
        <summary
            class="min-w-30 inline-flex cursor-pointer list-none items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 shadow-sm hover:bg-gray-50">

            <img src="{{ asset($languages[$currentLocale]['flag']) }}" alt="" width="20" height="14"
                class="!h-[14px] !w-[20px] shrink-0 rounded-sm object-cover">

            <span class="m-auto">{{ $languages[$currentLocale]['native_name'] }}</span>

            <svg class="ml-auto !h-3 !w-3 shrink-0 text-gray-400 transition-transform group-open:rotate-180"
                viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="m5 7 5 5 5-5" />
            </svg>
        </summary>

        <div
            class="min-w-35 absolute right-0 z-50 mt-2 overflow-hidden rounded-xl border border-gray-100 bg-white p-1.5 shadow-lg">
            @foreach ($languages as $code => $language)
                <form method="POST"
                    action="{{ route('localized.locale.switch', ['locale' => request()->route('locale')]) }}">
                    @csrf

                    <input type="hidden" name="locale" value="{{ $code }}">

                    <button type="submit" @class([
                        'flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition hover:bg-gray-100',
                        'bg-gray-50 font-semibold text-gray-900' => $currentLocale === $code,
                        'text-gray-600' => $currentLocale !== $code,
                    ])>
                        <img src="{{ asset($language['flag']) }}" alt=""
                            class="h-4 w-5 rounded-sm object-cover">

                        <span>{{ $language['native_name'] }}</span>

                        @if ($currentLocale === $code)
                            <svg class="ml-auto h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m5 12 4 4L19 6" />
                            </svg>
                        @endif
                    </button>
                </form>
            @endforeach
        </div>
    </details>
</div>
