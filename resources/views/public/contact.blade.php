@extends('public.layout')

@section('title', __('public.nav.contact') . ' — ' . __('public.brand.name'))

@section('content')
    <section class="bg-[#102741] py-14 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-300">{{ __('public.contact.eyebrow') }}</span>
            <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">{{ __('public.contact.title') }}</h1>
            <p class="mt-3 max-w-2xl text-slate-300">{{ __('public.contact.subtitle') }}</p>
        </div>
    </section>
    @php
        // All static content is here. $t picks English or Arabic.
        $t = fn(string $en, string $ar) => app()->isLocale('ar') ? $ar : $en;

        $hotline = '19XXX';
        $whatsapp = '201XXXXXXXXX'; // country code, digits only
        $email = 'info@example.com';
        $hours = $t('Every day, XX:XX to XX:XX', 'يومياً من XX:XX إلى XX:XX');

        $branches = [
            [
                'name' => $t('First Branch', 'الفرع الأول'),
                'address' => $t('Street, area, city', 'الشارع، المنطقة، المدينة'),
                'phone' => '01XXXXXXXXX',
                'map_url' => '#',
            ],
            [
                'name' => $t('Second Branch', 'الفرع الثاني'),
                'address' => $t('Street, area, city', 'الشارع، المنطقة، المدينة'),
                'phone' => '01XXXXXXXXX',
                'map_url' => '#',
            ],
        ];

        $field = 'mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2';
    @endphp

    <section class="mx-auto w-full max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-2">
            <div>
                <h1 class="text-3xl font-extrabold text-[#102741] sm:text-4xl">{{ $t('Contact us', 'تواصل معنا') }}</h1>
                <p class="mt-3 max-w-xl text-slate-600">
                    {{ $t('Call us, visit a branch or send a message.', 'اتصل بنا أو تفضل بزيارة أحد الفروع أو أرسل لنا رسالة.') }}
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="tel:{{ preg_replace('/\D/', '', $hotline) }}"
                        class="rounded-lg bg-[#102741] px-5 py-3 font-bold text-white hover:bg-[#1b3b60]">
                        {{ $t('Call', 'اتصل') }} <span dir="ltr">{{ $hotline }}</span>
                    </a>
                    <a href="mailto:{{ $email }}"
                        class="rounded-lg border border-slate-300 px-5 py-3 font-bold text-[#102741] hover:border-teal-600">{{ $email }}</a>
                </div>

                <h2 class="mt-8 text-lg font-bold text-[#102741]">{{ $t('Opening hours', 'مواعيد العمل') }}</h2>
                <p class="text-slate-600">{{ $hours }}</p>

                <h2 class="mt-8 text-lg font-bold text-[#102741]">{{ $t('Our branches', 'فروعنا') }}</h2>
                <ul class="mt-2 divide-y divide-slate-200">
                    @foreach ($branches as $branch)
                        <li class="py-4">
                            <strong class="block">{{ $branch['name'] }}</strong>
                            <span class="block text-slate-600">{{ $branch['address'] }}</span>
                            <span class="mt-1 flex flex-wrap gap-4 font-semibold text-teal-700">
                                <a href="tel:{{ preg_replace('/\D/', '', $branch['phone']) }}" dir="ltr"
                                    class="hover:underline">{{ $branch['phone'] }}</a>
                                <a href="{{ $branch['map_url'] }}" target="_blank" rel="noopener"
                                    class="hover:underline">{{ $t('Directions', 'الاتجاهات') }}</a>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <form id="contact-form" method="POST"
                action="{{ route('localized.contact.store', ['locale' => app()->getLocale()]) }}"
                data-whatsapp="{{ $whatsapp }}"
                class="flex h-full flex-col justify-between self-stretch rounded-2xl border border-slate-200 bg-white p-6">

                @csrf
                <div class="space-y-4">
                    <h2 class="text-xl font-bold text-[#102741]">{{ $t('Send us a message', 'أرسل لنا رسالة') }}</h2>

                    @if (session('contact_sent'))
                        <p class="rounded-lg bg-teal-50 p-3 text-teal-800">
                            {{ $t('Your message was sent.', 'تم إرسال رسالتك.') }}</p>
                    @endif
                    @if ($errors->any())
                        <p class="rounded-lg bg-rose-50 p-3 text-rose-800">{{ $errors->first() }}</p>
                    @endif

                    <label class="block font-semibold">{{ $t('Your name', 'الاسم') }}
                        <input type="text" name="name" value="{{ old('name') }}" maxlength="100" required
                            data-label="{{ $t('Name', 'الاسم') }}" class="{{ $field }}">
                    </label>
                    <label class="block font-semibold">{{ $t('Phone', 'رقم الهاتف') }}
                        <input type="tel" name="phone" value="{{ old('phone') }}" maxlength="30" required
                            data-label="{{ $t('Phone', 'الهاتف') }}" class="{{ $field }}">
                    </label>

                    <label class="block font-semibold">{{ $t('Message', 'الرسالة') }}
                        <textarea name="message" rows="4" maxlength="2000" required data-label="{{ $t('Message', 'الرسالة') }}"
                            class="{{ $field }}">{{ old('message') }}</textarea>
                    </label>
                </div>
                <div class="mt-6 flex gap-3">
                    <button type="submit"
                        class="flex-1 rounded-lg bg-teal-700 px-5 py-3 text-lg font-bold text-white hover:bg-teal-800">
                        {{ $t('Send message', 'إرسال الرسالة') }}
                    </button>
                    <button type="button" id="whatsapp-btn" aria-label="{{ $t('Send on WhatsApp', 'إرسال عبر واتساب') }}"
                        title="{{ $t('Send on WhatsApp', 'إرسال عبر واتساب') }}"
                        class="rounded-lg bg-[#25D366] px-4 text-white hover:bg-[#1da851]">
                        <i class="fa-brands fa-whatsapp text-2xl" aria-hidden="true"></i>
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
