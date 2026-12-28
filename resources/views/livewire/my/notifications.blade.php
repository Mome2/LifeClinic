<section class="mx-auto max-w-5xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#102741]">{{ __('app.notifications.page_title') }}</h1>
            <p class="mt-1 text-sm text-slate-500">
                {{ __('app.notifications.page_subtitle', ['count' => $unreadCount]) }}
            </p>
        </div>

        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all', ['locale' => app()->getLocale()]) }}">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-[#102741] shadow-sm transition hover:bg-slate-50">
                    <i class="fa-solid fa-check-double text-xs" aria-hidden="true"></i>
                    {{ __('app.notifications.mark_all_read') }}
                </button>
            </form>
        @endif
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="divide-y divide-slate-100">
            @forelse ($notifications as $item)
                @php
                    $isUnread = $item->read_at === null;
                    $presentation = app(\App\Support\SystemNotificationPresenter::class)->present($item->data);
                @endphp

                <article @class([
                    'flex flex-col gap-4 px-5 py-4 sm:flex-row sm:items-center sm:justify-between',
                    'bg-teal-50/40' => $isUnread,
                ])>
                    <div class="flex min-w-0 items-start gap-3">
                        <span @class([
                            'mt-0.5 flex size-10 shrink-0 items-center justify-center rounded-full',
                            'bg-amber-500/10 text-amber-700' => $presentation['tone'] === 'warning',
                            'bg-[#102741]/10 text-[#102741]' => $presentation['tone'] !== 'warning',
                        ])>
                            <i class="fa-solid {{ $presentation['icon'] }}" aria-hidden="true"></i>
                        </span>

                        <div class="min-w-0">
                            <h2 @class([
                                'text-sm text-[#102741]',
                                'font-bold' => $isUnread,
                                'font-semibold' => !$isUnread,
                            ])>
                                {{ $presentation['title'] }}
                            </h2>
                            <p class="mt-1 text-sm text-slate-600">{{ $presentation['body'] }}</p>
                            <p class="mt-1 text-xs text-slate-400">{{ $item->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2 ps-13 sm:ps-0">
                        <form method="POST"
                            action="{{ route('notifications.open', ['locale' => app()->getLocale(), 'notification' => $item->id]) }}">
                            @csrf
                            <button type="submit"
                                class="rounded-lg bg-[#102741] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#1b3b60]">
                                {{ __('app.notifications.open') }}
                            </button>
                        </form>

                        @if ($isUnread)
                            <form method="POST"
                                action="{{ route('notifications.read', ['locale' => app()->getLocale(), 'notification' => $item->id]) }}">
                                @csrf
                                <button type="submit"
                                    class="rounded-lg px-3 py-1.5 text-xs font-semibold text-teal-700 transition hover:bg-teal-50">
                                    {{ __('app.notifications.mark_read') }}
                                </button>
                            </form>
                        @else
                            <form method="POST"
                                action="{{ route('notifications.unread', ['locale' => app()->getLocale(), 'notification' => $item->id]) }}">
                                @csrf
                                <button type="submit"
                                    class="rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100">
                                    {{ __('app.notifications.mark_unread') }}
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="px-6 py-16 text-center">
                    <span class="mx-auto flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                        <i class="fa-regular fa-bell-slash text-lg" aria-hidden="true"></i>
                    </span>
                    <h2 class="mt-4 text-sm font-semibold text-slate-700">{{ __('app.notifications.empty_title') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('app.notifications.empty_subtitle') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    {{ $notifications->links() }}
</section>
