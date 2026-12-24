<div>

    <footer class="border-t border-slate-800 bg-[#102741] text-slate-300">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">

                {{-- Brand + Quick Links + Social Media --}}
                <div class="flex flex-col gap-8 lg:col-span-2">

                    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2">

                        {{-- Brand --}}
                        <div>
                            <div class="flex items-center gap-2.5">
                                <img src="{{ asset('lifeclinic-mark3.svg') }}" alt="Life Clinic" class="h-8 w-8">

                                <span class="text-lg font-bold text-white">
                                    {{ __('public.brand.name') }}
                                </span>
                            </div>

                            <p class="mt-3 text-sm leading-relaxed text-slate-400">
                                {{ __('public.footer.about_text') }}
                            </p>
                        </div>

                        {{-- Quick Links --}}
                        <div>
                            <h4 class="text-sm font-bold uppercase tracking-wider text-white">
                                {{ __('public.footer.quick_links') }}
                            </h4>

                            <ul class="mt-3 space-y-2 text-sm">
                                @foreach ($quickLinks as $link)
                                    <li>
                                        <a href="{{ $link['url'] }}" class="transition-colors hover:text-teal-300">
                                            {{ $link['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                    </div>

                    {{-- Social Media --}}
                    @if ($socials)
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
                    @endif

                </div>

                {{-- Working Hours + Contact + Addresses --}}
                <div class="grid grid-cols-2 gap-x-6 gap-y-5 lg:col-span-2">

                    {{-- Working Hours --}}
                    @if ($workingDays)
                        <div>
                            <h4 class="text-sm font-bold uppercase tracking-wider text-white">
                                {{ __('public.footer.working_hours') }}
                            </h4>

                            <ul class="mt-3 space-y-1.5 text-sm text-slate-200">
                                @foreach ($workingDays as $workingDay)
                                    <li class="flex gap-3">
                                        <span>{{ $workingDay['day'] }}:</span>
                                        <span class="whitespace-nowrap">{{ $workingDay['hours'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Contact Information --}}
                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-wider text-white">
                            {{ __('public.footer.contact_us') }}
                        </h4>

                        <ul class="mt-3 space-y-2 text-sm">

                            {{-- Clinic Email --}}
                            @if ($clinic?->email)
                                <li>
                                    <a href="mailto:{{ $clinic->email }}"
                                        class="inline-flex items-center gap-2 text-slate-200 transition-colors hover:text-teal-300">

                                        <i class="fa-solid fa-envelope text-xs" aria-hidden="true"></i>

                                        <span>{{ $clinic->email }}</span>
                                    </a>
                                </li>
                            @endif

                            {{-- Branch Phone Numbers --}}
                            @foreach ($branches as $branch)
                                @foreach ($branch->phones as $phone)
                                    <li>
                                        @if ($branch->whatsapp === $phone)
                                            <a href="https://wa.me/{{ $branch->whatsapp }}" target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-2 text-slate-200 transition-colors hover:text-teal-300">
                                                <i class="fa-brands fa-whatsapp text-sm" aria-hidden="true"></i></a> /
                                        @endif
                                        <a href="tel:{{ $phone }}"
                                            class="inline-flex items-center gap-2 text-slate-200 transition-colors hover:text-teal-300">
                                            <i class="fa-solid fa-phone rtl:rotate-y-180 text-xs"
                                                aria-hidden="true"></i>
                                            <span dir="ltr">{{ $phone }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            @endforeach

                        </ul>
                    </div>

                </div>
                {{-- Branch Addresses --}}
                @if ($branches)
                    <div class="col-span-3">
                        <h4 class="text-sm font-bold uppercase tracking-wider text-white">
                            {{ __('public.footer.address') }}
                        </h4>

                        <ul class="mt-3 space-y-2 text-sm text-slate-400">
                            @foreach ($branches as $branch)
                                @if ($branch->address)
                                    <li class="flex items-start gap-2">
                                        <i class="fa-solid fa-location-dot mt-1 text-teal-300" aria-hidden="true"></i>

                                        <a href="{{ $branch->address }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center gap-2 text-sm font-bold transition hover:text-teal-700">
                                            <span>{{ $branch->address }}</span>
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Copyright + Legal + Employee Login --}}
            <div
                class="mt-8 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-5 text-xs text-slate-400 sm:flex-row">

                <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2 sm:justify-start">

                    <p>
                        &copy; {{ $year }} {{ __('public.brand.name') }}.
                        {{ __('public.footer.rights') }}
                    </p>

                    <span aria-hidden="true">·</span>

                    <a href="{{ route('public.terms', ['locale' => $locale]) }}"
                        class="underline-offset-4 transition-colors hover:text-white hover:underline">
                        {{ __('public.footer.terms_of_use') }}
                    </a>

                    <span aria-hidden="true">·</span>

                    <a href="{{ route('public.privacy', ['locale' => $locale]) }}"
                        class="underline-offset-4 transition-colors hover:text-white hover:underline">
                        {{ __('public.footer.privacy_policy') }}
                    </a>

                </div>

                @guest
                    <a href="{{ route('login', ['locale' => $locale]) }}"
                        class="underline-offset-4 transition-colors hover:text-white hover:underline">

                        {{ __('public.nav.employee_login') }}
                        <i class="fa-solid fa-arrow-right text-sm rtl:rotate-180" aria-hidden="true"></i>
                    </a>
                @endguest

                @auth
                    <a href="{{ route('app', ['locale' => $locale]) }}"
                        class="underline-offset-4 transition-colors hover:text-white hover:underline">

                        {{ __('public.footer.dashboard') }}
                        <i class="fa-solid fa-arrow-right text-sm rtl:rotate-180" aria-hidden="true"></i>
                    </a>
                @endauth

            </div>

        </div>
    </footer>

</div>
