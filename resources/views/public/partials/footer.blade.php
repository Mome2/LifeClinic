@php
    $currentLocale = app()->getLocale();
    $phones = config('clinic.phone_numbers', []);
    $addresses = config('clinic.addresses', []);

    // Placeholder links: replace each '#' with the real page.
    $socials = [
        ['label' => 'Facebook', 'icon' => 'fa-facebook-f', 'url' => '#'],
        ['label' => 'Instagram', 'icon' => 'fa-instagram', 'url' => '#'],
        ['label' => 'WhatsApp', 'icon' => 'fa-whatsapp', 'url' => '#'],
        ['label' => 'Messenger', 'icon' => 'fa-facebook-messenger', 'url' => '#'],
        ['label' => 'TikTok', 'icon' => 'fa-tiktok', 'url' => '#'],
        ['label' => 'YouTube', 'icon' => 'fa-youtube', 'url' => '#'],
        ['label' => 'Snapchat', 'icon' => 'fa-snapchat', 'url' => '#'],
        ['label' => 'Telegram', 'icon' => 'fa-telegram', 'url' => '#'],
        ['label' => 'X', 'icon' => 'fa-x-twitter', 'url' => '#'],
        ['label' => 'LinkedIn', 'icon' => 'fa-linkedin-in', 'url' => '#'],
    ];

    $links = ['services', 'about', 'doctors', 'prices', 'gallery'];
@endphp

<footer class="border-t border-slate-800 bg-[#102741] text-slate-300">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">

            {{-- Brand + Quick Links, with socials underneath --}}
            <div class="flex flex-col gap-8 lg:col-span-2">
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <img src="{{ asset('lifeclinic-mark3.svg') }}" alt="Life Clinic" class="h-8 w-8">
                            <span class="text-lg font-bold text-white">{{ __('public.brand.name') }}</span>
                        </div>
                        <p class="mt-3 text-sm leading-relaxed text-slate-400">
                            {{ __('public.footer.about_text') }}
                        </p>
                    </div>

                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-wider text-white">
                            {{ __('public.footer.quick_links') }}
                        </h4>
                        <ul class="mt-3 space-y-2 text-sm">
                            @foreach ($links as $link)
                                <li>
                                    <a href="{{ route('localized.pages.' . $link, ['locale' => $currentLocale]) }}"
                                        class="transition-colors hover:text-teal-300">
                                        {{ __('public.nav.' . $link) }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Social Media --}}
                <div class="lg:mt-auto">
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white">
                        {{ __('public.footer.follow_us') }}
                    </h4>
                    <div class="mt-3 flex flex-wrap gap-3">
                        @foreach ($socials as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}"
                                class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-lg transition-colors hover:border-teal-300 hover:text-teal-300">
                                <i class="fa-brands {{ $social['icon'] }}" aria-hidden="true"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Working Hours + Contact + Addresses --}}
            <div class="grid grid-cols-2 gap-x-6 gap-y-5 lg:col-span-2">

                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white">
                        {{ __('public.footer.working_hours') }}
                    </h4>
                    <ul class="mt-3 space-y-1.5 text-sm text-slate-200">
                        <li>{{ __('Sat') }}: {{ __('public.footer.hours_time') }}</li>
                        <li>{{ __('Sun') }}: {{ __('public.footer.hours_time') }}</li>
                        <li>{{ __('Mon') }}: {{ __('public.footer.hours_time') }}</li>
                        <li>{{ __('Tue') }}: {{ __('public.footer.hours_time') }}</li>
                        <li>{{ __('Wed') }}: {{ __('public.footer.hours_time') }}</li>
                        <li>{{ __('Thu') }}: {{ __('public.footer.hours_time') }}</li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white">
                        {{ __('public.footer.contact_us') }}
                    </h4>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($phones as $phone)
                            <li>
                                <a href="tel:{{ $phone }}"
                                    class="inline-flex items-center gap-2 text-slate-200 transition-colors hover:text-teal-300">
                                    <i class="fa-solid fa-phone text-xs" aria-hidden="true"></i>
                                    <span dir="ltr">{{ $phone }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-span-2">
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white">
                        {{ __('public.footer.address') }}
                    </h4>
                    <ul class="mt-3 space-y-2 text-sm text-slate-400">
                        @foreach ($addresses as $address)
                            <li class="flex items-start gap-2">
                                <i class="fa-solid fa-location-dot mt-1 text-teal-300" aria-hidden="true"></i>
                                <span>{{ __('public.footer.' . $address) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

            </div>
        </div>

        {{-- Copyright + Legal + Employee Login --}}
        <div
            class="mt-8 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-5 text-xs text-slate-400 sm:flex-row">
            <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2 sm:justify-start">
                <p>
                    &copy; {{ date('Y') }} {{ __('public.brand.name') }}.
                    {{ __('public.footer.rights') }}
                </p>

                <span aria-hidden="true">·</span>

                <a href="{{ route('localized.pages.terms', ['locale' => $currentLocale]) }}"
                    class="underline-offset-4 transition-colors hover:text-white hover:underline">
                    {{ __('public.footer.terms_of_use') }}
                </a>

                <span aria-hidden="true">·</span>

                <a href="{{ route('localized.pages.privacy', ['locale' => $currentLocale]) }}"
                    class="underline-offset-4 transition-colors hover:text-white hover:underline">
                    {{ __('public.footer.privacy_policy') }}
                </a>
            </div>
            @guest
                <a href="{{ route('localized.login', ['locale' => $currentLocale]) }}"
                    class="underline-offset-4 transition-colors hover:text-white hover:underline">
                    {{ __('public.nav.employee_login') }}
                    {{ app()->isLocale('ar') ? '←' : '→' }}
                </a>
            @endguest
            @auth
                <a href="{{ route('localized.dashboard', ['locale' => $currentLocale]) }}"
                    class="underline-offset-4 transition-colors hover:text-white hover:underline">
                    {{ __('public.footer.dashboard') }}
                    {{ app()->isLocale('ar') ? '←' : '→' }}
                </a>
            @endauth
        </div>

    </div>
</footer>
