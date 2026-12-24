<div {{ $attributes }}>
    @guest
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        {{-- Replace the fallback number below with your business WhatsApp number (country code + number, no + or spaces) --}}
        <form id="contact-form" method="POST" action="{{ route('contact.store', ['locale' => app()->getLocale()]) }}"
            class="flex h-full flex-col justify-between self-stretch rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition-shadow duration-300 hover:shadow-md sm:p-8">

            @csrf

            <div class="space-y-5">
                {{-- Header --}}
                <div class="space-y-1">
                    <h2 class="text-2xl font-bold tracking-tight text-[#102741]">
                        {{ __('contact.title') }}
                    </h2>
                    <p class="text-sm text-slate-500">
                        {{ __('contact.subtitle') }}
                    </p>
                </div>

                {{-- Success Message (server-rendered, after a normal submit) --}}
                @if (session('contact_sent'))
                    <div role="status" data-server-alert
                        class="flex items-start gap-2.5 rounded-xl border border-teal-200 bg-teal-50 p-3.5 text-sm font-medium text-teal-800">
                        <i class="fa-solid fa-circle-check mt-0.5 text-teal-600" aria-hidden="true"></i>
                        <span>{{ __('contact.sent_message') }}</span>
                    </div>
                @endif

                {{-- Validation Error Message (server-rendered, after a normal submit) --}}
                @if ($errors->any())
                    <div role="alert" data-server-alert
                        class="flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 p-3.5 text-sm font-medium text-rose-800">
                        <i class="fa-solid fa-circle-exclamation mt-0.5 text-rose-600" aria-hidden="true"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                {{-- Success / error message (filled by JS after the WhatsApp background submit) --}}
                <div id="contact-alert" class="hidden" aria-live="polite"></div>

                {{-- Name Field --}}
                <div class="space-y-1.5">
                    <label for="contact-name" class="block text-sm font-semibold text-[#102741]">
                        {{ __('contact.name_label') }}
                        <span class="text-rose-500" aria-hidden="true">*</span>
                    </label>
                    <input type="text" id="contact-name" name="name" value="{{ old('name') }}" maxlength="100"
                        required autocomplete="name" data-label="{{ __('contact.name_label') }}"
                        placeholder="{{ __('contact.name_placeholder') }}"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-teal-600 focus:bg-white focus:ring-2 focus:ring-teal-600/20">
                </div>

                {{-- Phone Field --}}
                <div class="space-y-1.5">
                    <label for="contact-phone" class="block text-sm font-semibold text-[#102741]">
                        {{ __('contact.phone_label') }}
                        <span class="text-rose-500" aria-hidden="true">*</span>
                    </label>
                    <input dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}" type="tel" id="contact-phone"
                        name="phone" value="{{ old('phone') }}" maxlength="30" required autocomplete="tel"
                        data-label="{{ __('contact.phone_label') }}" placeholder="{{ __('contact.phone_placeholder') }}"
                        class="w-full rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-teal-600 focus:bg-white focus:ring-2 focus:ring-teal-600/20">
                </div>

                {{-- Message Field --}}
                <div class="space-y-1.5">
                    <label for="contact-message" class="block text-sm font-semibold text-[#102741]">
                        {{ __('contact.message_label') }}
                        <span class="text-rose-500" aria-hidden="true">*</span>
                    </label>
                    <textarea id="contact-message" name="message" rows="4" maxlength="2000" required
                        data-label="{{ __('contact.message_label') }}" placeholder="{{ __('contact.message_placeholder') }}"
                        class="w-full resize-y rounded-xl border border-slate-300 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 outline-none transition focus:border-teal-600 focus:bg-white focus:ring-2 focus:ring-teal-600/20">{{ old('message') }}</textarea>
                </div>
                <x-turnstile class="mt-5 flex justify-center" data-form="contact" aria-label="Security verification" />
            </div>

            {{-- Actions --}}
            <div class="mt-6">
                <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-teal-700 px-5 py-3 text-base font-bold text-white shadow-sm transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-60">
                    <i class="fa-solid fa-paper-plane text-sm" aria-hidden="true"></i>
                    <span>{{ __('contact.submit_button') }}</span>
                </button>
            </div>
        </form>
    @endguest
</div>
