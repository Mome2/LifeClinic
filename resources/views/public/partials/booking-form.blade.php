@php
    $currencyCode = config('localization.currency.code', 'EGP');
    $currencySymbol = config('localization.currency.symbol', 'ج.م');
    $displayCurrency = app()->isLocale('ar') ? $currencySymbol : $currencyCode;

    // Normalize Egyptian mobile number from config/clinic.php (e.g., 01152577553 -> 201152577553)
    $rawPhone = config('clinic.whatsapp') ?: config('clinic.phone_numbers')[0] ?? '01152577553';
    $cleanDigits = preg_replace('/\D+/', '', $rawPhone);
    $waNumber = str_starts_with($cleanDigits, '0') ? '2' . $cleanDigits : $cleanDigits;

    $bookingServices = [
        ['id' => 'assessment', 'name' => __('public.prices.items.assessment.title'), 'price' => 350],
        ['id' => 'single_session', 'name' => __('public.prices.items.single.title'), 'price' => 300],
        ['id' => 'sports_rehab', 'name' => __('public.prices.items.sports.title'), 'price' => 400],
        ['id' => 'package_6', 'name' => __('public.prices.items.pkg6.title'), 'price' => 1600],
        ['id' => 'package_12', 'name' => __('public.prices.items.pkg12.title'), 'price' => 3000],
    ];
@endphp

<section id="booking-section" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="grid lg:grid-cols-5">
            {{-- Left Info & Price Summary Panel --}}
            <div class="flex flex-col justify-between bg-[#102741] p-8 text-white lg:col-span-2 lg:p-10">
                <div>
                    <span class="inline-block rounded-full bg-teal-500/20 px-3 py-1 text-xs font-semibold text-teal-300">
                        {{ __('public.booking.eyebrow') }}
                    </span>
                    <h2 class="mt-3 text-2xl font-bold sm:text-3xl">
                        {{ __('public.booking.title') }}
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">
                        {{ __('public.booking.subtitle') }}
                    </p>

                    {{-- Live Selected Price Card --}}
                    <div class="mt-8 rounded-2xl border border-white/15 bg-white/5 p-5">
                        <span class="text-xs font-medium uppercase tracking-wider text-slate-400">
                            {{ __('public.booking.estimated_fee') }}
                        </span>
                        <div class="mt-1 flex items-baseline gap-2">
                            <span id="booking-price-display" class="text-3xl font-extrabold text-teal-300">350</span>
                            <span class="text-sm font-semibold text-slate-200">{{ $displayCurrency }}</span>
                        </div>
                        <p id="booking-service-label" class="mt-1 text-xs text-slate-300">
                            {{ $bookingServices[0]['name'] }}
                        </p>
                    </div>
                </div>

                <div class="mt-8 border-t border-white/10 pt-6 text-xs text-slate-300">
                    <p class="font-semibold text-white">{{ __('public.booking.hours_note_title') }}</p>
                    <p class="mt-1">{{ __('public.booking.hours_note_body') }}</p>
                </div>
            </div>

            {{-- Right WhatsApp Booking Form --}}
            <div class="p-8 lg:col-span-3 lg:p-10">
                <form id="whatsapp-booking-form" class="space-y-5">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="patient_name" class="block text-sm font-semibold text-[#102741]">
                                {{ __('public.booking.fields.name') }} *
                            </label>
                            <input type="text" id="patient_name" required
                                placeholder="{{ __('public.booking.placeholders.name') }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                        </div>

                        <div>
                            <label for="patient_phone" class="block text-sm font-semibold text-[#102741]">
                                {{ __('public.booking.fields.phone') }} *
                            </label>
                            <input type="tel" id="patient_phone" required dir="ltr" placeholder="01XXXXXXXXX"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="booking_service" class="block text-sm font-semibold text-[#102741]">
                                {{ __('public.booking.fields.service') }} *
                            </label>
                            <select id="booking_service"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                                @foreach ($bookingServices as $srv)
                                    <option value="{{ $srv['name'] }}" data-price="{{ $srv['price'] }}">
                                        {{ $srv['name'] }} — {{ $srv['price'] }} {{ $displayCurrency }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="booking_branch" class="block text-sm font-semibold text-[#102741]">
                                {{ __('public.booking.fields.branch') }} *
                            </label>
                            <select id="booking_branch"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                                <option value="{{ __('public.footer.branch_1.name') }}">
                                    {{ __('public.footer.branch_1.name') }}</option>
                                <option value="{{ __('public.footer.branch_2.name') }}">
                                    {{ __('public.footer.branch_2.name') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="booking_date" class="block text-sm font-semibold text-[#102741]">
                                {{ __('public.booking.fields.date') }} *
                            </label>
                            <input type="date" id="booking_date" required min="{{ date('Y-m-d') }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                        </div>

                        <div>
                            <label for="booking_time" class="block text-sm font-semibold text-[#102741]">
                                {{ __('public.booking.fields.time') }}
                            </label>
                            <select id="booking_time"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                                <option value="04:00 PM - 06:00 PM">04:00 PM – 06:00 PM</option>
                                <option value="06:00 PM - 08:00 PM">06:00 PM – 08:00 PM</option>
                                <option value="08:00 PM - 10:00 PM">08:00 PM – 10:00 PM</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="booking_notes" class="block text-sm font-semibold text-[#102741]">
                            {{ __('public.booking.fields.notes') }}
                        </label>
                        <textarea id="booking_notes" rows="2" placeholder="{{ __('public.booking.placeholders.notes') }}"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none"></textarea>
                    </div>

                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2.5 rounded-xl bg-emerald-600 px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z" />
                        </svg>
                        <span>{{ __('public.booking.submit_whatsapp') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        (function() {
            const serviceSelect = document.getElementById('booking_service');
            const priceDisplay = document.getElementById('booking-price-display');
            const serviceLabel = document.getElementById('booking-service-label');
            const form = document.getElementById('whatsapp-booking-form');

            if (!serviceSelect || !form) return;

            serviceSelect.addEventListener('change', function() {
                const selected = this.options[this.selectedIndex];
                priceDisplay.textContent = selected.dataset.price || '0';
                serviceLabel.textContent = selected.value;
            });

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const name = document.getElementById('patient_name').value.trim();
                const phone = document.getElementById('patient_phone').value.trim();
                const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
                const service = selectedOption.value;
                const price = selectedOption.dataset.price;
                const branch = document.getElementById('booking_branch').value;
                const date = document.getElementById('booking_date').value;
                const time = document.getElementById('booking_time').value;
                const notes = document.getElementById('booking_notes').value.trim();

                const lines = [
                    "{{ __('public.booking.wa_header') }}",
                    "• {{ __('public.booking.fields.name') }}: " + name,
                    "• {{ __('public.booking.fields.phone') }}: " + phone,
                    "• {{ __('public.booking.fields.service') }}: " + service + " (" + price +
                    " {{ $displayCurrency }})",
                    "• {{ __('public.booking.fields.branch') }}: " + branch,
                    "• {{ __('public.booking.fields.date') }}: " + date,
                    "• {{ __('public.booking.fields.time') }}: " + time,
                ];

                if (notes) {
                    lines.push("• {{ __('public.booking.fields.notes') }}: " + notes);
                }

                const waUrl = "https://wa.me/{{ $waNumber }}?text=" + encodeURIComponent(lines.join("\n"));
                window.open(waUrl, '_blank', 'noopener,noreferrer');
            });
        })();
    </script>
@endpush
