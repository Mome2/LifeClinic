<div {{ $attributes }}>
    @guest
        <section id="booking-section" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-200 bg-[#102741] p-8 text-white lg:p-10">
                    <span class="inline-block rounded-full bg-teal-500/20 px-3 py-1 text-xs font-semibold text-teal-300">
                        {{ __('public.booking.badge') }}
                    </span>

                    <h2 class="mt-3 text-2xl font-bold sm:text-3xl">
                        {{ __('public.booking.title') }}
                    </h2>

                    <p class="mt-3 text-sm leading-relaxed text-slate-300">
                        {{ __('public.booking.description') }}
                    </p>
                </div>

                <div class="p-8 lg:p-10">
                    @if (session('appointment_request_sent'))
                        <div role="status"
                            class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
                            {{ __('public.booking.success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" data-server-alert
                            class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-medium text-rose-800">
                            <i class="fa-solid fa-circle-exclamation mt-0.5 text-rose-600" aria-hidden="true"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form id="appointment-request-form" method="POST" action="{{ $action ?? request()->url() }}"
                        class="space-y-5">
                        @csrf

                        <div class="grid gap-5 sm:grid-cols-3">
                            <div>
                                <label for="patient_name" class="block text-sm font-semibold text-[#102741]">
                                    {{ __('public.booking.fields.name') }} <span class="text-red-500">*</span>
                                </label>

                                <input type="text" id="patient_name" name="patient_name"
                                    value="{{ old('patient_name') }}" required maxlength="120" autocomplete="name"
                                    placeholder="{{ __('public.booking.fields.name_placeholder') }}"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">

                                @error('patient_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="patient_phone" class="block text-sm font-semibold text-[#102741]">
                                    {{ __('public.booking.fields.phone') }} <span class="text-red-500">*</span>
                                </label>

                                <input type="tel" id="patient_phone" name="phone" value="{{ old('phone') }}"
                                    required maxlength="25" dir="ltr" autocomplete="tel" placeholder="01XXXXXXXXX"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">

                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="patient_whatsapp" class="block text-sm font-semibold text-[#102741]">
                                    {{ __('public.booking.fields.whatsapp') }}
                                </label>

                                <input type="tel" id="patient_whatsapp" name="whatsapp" value="{{ old('whatsapp') }}"
                                    maxlength="25" dir="ltr" autocomplete="tel" placeholder="01XXXXXXXXX"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">

                                @error('whatsapp')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="booking_service" class="block text-sm font-semibold text-[#102741]">
                                {{ __('public.booking.fields.service') }} <span class="text-red-500">*</span>
                            </label>

                            <select id="booking_service" name="service" required
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                                <option value="">
                                    {{ __('public.booking.fields.service_placeholder') }}
                                </option>

                                @foreach ($services as $categoryName => $categoryServices)
                                    <optgroup label="{{ $categoryName }}">
                                        @foreach ($categoryServices as $service)
                                            <option value="service:{{ $service->id }}" @selected(old('service') === "service:{$service->id}")>
                                                {{ $service->{'name_' . app()->getLocale()} }}
                                            </option>

                                            @foreach ($service->packages as $package)
                                                <option value="package:{{ $package->id }}" @selected(old('service') === "package:{$package->id}")>
                                                    {{ $service->{'name_' . app()->getLocale()} }}
                                                    — {{ $package->{'name_' . app()->getLocale()} }}
                                                </option>
                                            @endforeach
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>

                            @error('service')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-5 sm:grid-cols-3">
                            <div>
                                <label for="booking_branch" class="block text-sm font-semibold text-[#102741]">
                                    {{ __('public.booking.fields.branch') }} <span class="text-red-500">*</span>
                                </label>

                                <select id="booking_branch" name="branch_id" required
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                                    <option value="">
                                        {{ __('public.booking.fields.branch_placeholder') }}
                                    </option>

                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}" @selected((string) old('branch_id') === (string) $branch->id)>
                                            {{ $branch->{'name_' . app()->getLocale()} }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('branch_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="booking_date" class="block text-sm font-semibold text-[#102741]">
                                    {{ __('public.booking.fields.date') }} <span class="text-red-500">*</span>
                                </label>

                                <input type="date" id="booking_date" name="date" value="{{ old('date') }}" required
                                    min="{{ now()->toDateString() }}"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">

                                @error('date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="booking_time" class="block text-sm font-semibold text-[#102741]">
                                    {{ __('public.booking.fields.time') }} <span class="text-red-500">*</span>
                                </label>

                                <select id="booking_time" name="time" required
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                                    <option value="">
                                        {{ __('public.booking.fields.time_placeholder') }}
                                    </option>

                                    @for ($hour = 16; $hour <= 22; $hour++)
                                        @php
                                            $value = sprintf('%02d:00:00', $hour);
                                            $hour12 = $hour % 12 ?: 12;
                                            $label = "{$hour12} " . __('public.booking.hour_pm');
                                        @endphp
                                        <option value="{{ $value }}" @selected(old('time') === $value)>
                                            {{ $label }}
                                        </option>
                                    @endfor
                                </select>

                                @error('time')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="booking_notes" class="block text-sm font-semibold text-[#102741]">
                                {{ __('public.booking.fields.notes') }}
                            </label>

                            <textarea id="booking_notes" name="message" rows="3" maxlength="1000"
                                placeholder="{{ __('public.booking.fields.notes_placeholder') }}"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">{{ old('message') }}</textarea>

                            @error('message')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <label for="is_insurance_patient"
                            class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-[#102741]">
                            <input type="hidden" name="is_insurance_patient" value="0">
                            <input type="checkbox" id="is_insurance_patient" name="is_insurance_patient" value="1"
                                @checked(old('is_insurance_patient') == 1)
                                class="size-5 rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                            {{ __('public.booking.fields.insurance_patient') }}
                        </label>

                        <x-turnstile class="mt-5" />

                        @error('cf-turnstile-response')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2.5 rounded-xl bg-emerald-600 px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                            {{ __('public.booking.submit') }}
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <script>
            (() => {
                const slotCounts = @json($slotCounts ?? []);
                const maxPerSlot = 5;

                const branchEl = document.getElementById('booking_branch');
                const dateEl = document.getElementById('booking_date');
                const timeEl = document.getElementById('booking_time');
                if (!branchEl || !dateEl || !timeEl) return;

                const labels = new Map(
                    Array.from(timeEl.options).map(o => [o.value, o.textContent.trim()])
                );

                const syncSlots = () => {
                    const branchId = branchEl.value;
                    const date = dateEl.value;

                    Array.from(timeEl.options).forEach(opt => {
                        if (!opt.value) return;
                        const base = labels.get(opt.value) ?? opt.value;

                        if (!branchId || !date) {
                            opt.disabled = false;
                            opt.textContent = base;
                            return;
                        }

                        const full = (slotCounts[`${date}|${branchId}|${opt.value}`] ?? 0) >= maxPerSlot;
                        opt.disabled = full;
                        opt.textContent = full ? `${base} — Full` : base;
                        if (full && timeEl.value === opt.value) timeEl.value = '';
                    });
                };

                branchEl.addEventListener('change', syncSlots);
                dateEl.addEventListener('change', syncSlots);
                syncSlots();
            })();
        </script>

        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endguest
</div>
