<div {{ $attributes->class('relative inline-flex shrink-0 items-center') }}>
    <details class="group relative">
        <summary aria-label="{{ __('app.nav.notifications') }}"
            class="relative flex size-9 cursor-pointer list-none items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-[#102741] focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-500/30 [&::-webkit-details-marker]:hidden">
            <i class="fa-solid fa-bell text-sm" aria-hidden="true"></i>

            @if ($unreadCount > 0)
                <span class="absolute -end-0.5 -top-0.5 flex size-3" aria-label="{{ __('app.notifications.unread') }}">
                    <span class="absolute inline-flex size-full animate-ping rounded-full bg-red-400 opacity-75"></span>
                    <span class="relative inline-flex size-3 rounded-full border-2 border-white bg-red-600"></span>
                </span>
            @endif
        </summary>

        {{-- < lg: viewport-safe sheet under header; lg+: crisp popover --}}
        <div
            class="lg:w-88 fixed inset-x-3 top-[72px] z-50 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xl lg:fixed lg:inset-x-auto lg:end-4 lg:top-auto lg:mt-2 xl:absolute xl:inset-x-auto xl:end-0 xl:top-full">
            {{-- Header --}}
            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-semibold text-[#102741]">
                        {{ __('app.nav.notifications') }}
                    </h2>
                    @if ($unreadCount > 0)
                        <span class="rounded-full bg-teal-50 px-2 py-0.5 text-[11px] font-semibold text-teal-700">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </div>

                @if ($unreadCount > 0)
                    <form method="POST"
                        action="{{ route('notifications.read-all', ['locale' => app()->getLocale()]) }}">
                        @csrf
                        <button type="submit"
                            class="cursor-pointer text-xs font-medium text-teal-600 transition hover:text-teal-700 hover:underline">
                            {{ __('app.notifications.mark_all_read') }}
                        </button>
                    </form>
                @endif
            </div>

            {{-- Scrollable list --}}
            <div class="max-h-80 divide-y divide-slate-100 overflow-y-auto overscroll-contain">
                @forelse ($notifications as $item)
                    @php($isUnread = empty($item['read_at']))
                    <form method="POST"
                        action="{{ route('notifications.open', ['locale' => app()->getLocale(), 'notification' => $item['id']]) }}">
                        @csrf
                        <button type="submit" @class([
                            'group/item flex w-full items-start gap-3 px-4 py-3 text-start transition',
                            'bg-teal-50/45 hover:bg-teal-50/80' => $isUnread,
                            'hover:bg-slate-50' => !$isUnread,
                        ])>
                            <span @class([
                                'mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-full text-xs',
                                'bg-amber-500/10 text-amber-700' => $item['tone'] === 'warning',
                                'bg-[#102741]/10 text-[#102741]' => $item['tone'] !== 'warning',
                            ])>
                                <i class="fa-solid {{ $item['icon'] }}" aria-hidden="true"></i>
                            </span>

                            <span class="min-w-0 flex-1">
                                <span class="flex items-start justify-between gap-2">
                                    <span @class([
                                        'truncate text-xs leading-5',
                                        'font-semibold text-[#102741]' => $isUnread,
                                        'font-medium text-slate-700' => !$isUnread,
                                    ])>
                                        {{ $item['title'] }}
                                    </span>
                                    @if ($isUnread)
                                        <span class="mt-1.5 size-2 shrink-0 rounded-full bg-teal-600"
                                            aria-hidden="true"></span>
                                    @endif
                                </span>
                                <span class="mt-0.5 block line-clamp-2 text-[11px] leading-4 text-slate-500">
                                    {{ $item['body'] }}
                                </span>
                                <span class="mt-1 block text-[10px] font-medium text-slate-400">
                                    {{ $item['created_at']->diffForHumans() }}
                                </span>
                            </span>
                        </button>
                    </form>
                @empty
                    <div class="px-6 py-10 text-center">
                        <div
                            class="mx-auto mb-2.5 flex size-10 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <i class="fa-regular fa-bell-slash text-sm" aria-hidden="true"></i>
                        </div>
                        <p class="text-xs font-semibold text-slate-700">
                            {{ __('app.notifications.empty_title') }}
                        </p>
                        <p class="mt-0.5 text-[11px] text-slate-400">
                            {{ __('app.notifications.empty_subtitle') }}
                        </p>
                    </div>
                @endforelse
            </div>

            {{-- Footer --}}
            <div class="border-t border-slate-100 bg-slate-50/70 px-4 py-2.5 text-center">
                <a href="{{ route('notifications.index', ['locale' => app()->getLocale()]) }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#102741] transition hover:text-teal-700">
                    <span>{{ __('app.notifications.view_all') }}</span>
                    <i class="fa-solid fa-arrow-right text-[10px] rtl:rotate-180" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </details>
</div>
