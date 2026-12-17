@extends('public.layout')

@section('title', __('public.nav.gallery') . ' — ' . __('public.brand.name'))

@section('content')
    @php
        // Every .mp4 in this folder appears on the page automatically
        $videos = glob(public_path('videos/*.mp4')) ?: [];
    @endphp

    <section class="bg-[#102741] py-14 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-300">{{ __('public.gallery.eyebrow') }}</span>
            <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">{{ __('public.gallery.title') }}</h1>
            <p class="mt-3 max-w-2xl text-slate-300">{{ __('public.gallery.subtitle') }}</p>
        </div>
    </section>

    {{-- Photos --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @for ($i = 1; $i <= 6; $i++)
                @php $photo = "images/public/gallery-{$i}.jpg"; @endphp

                @if (file_exists(public_path($photo)))
                    <img src="{{ asset($photo) }}" alt="{{ __("public.gallery.photo_{$i}") }}" loading="lazy"
                        class="aspect-[4/3] w-full rounded-2xl object-cover">
                @else
                    <div
                        class="flex aspect-[4/3] flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-white p-6 text-center">
                        <p class="text-sm font-semibold text-slate-700">{{ __("public.gallery.photo_{$i}") }}</p>
                        <code
                            class="mt-1 rounded bg-slate-100 px-2.5 py-1 text-xs text-slate-500">public/{{ $photo }}</code>
                    </div>
                @endif
            @endfor
        </div>
    </section>

    {{-- Videos: hidden until the folder has at least one file --}}
    @if (count($videos))
        <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
            <h2 class="mb-6 text-2xl font-extrabold text-[#102741]">{{ __('public.gallery.videos_title') }}</h2>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($videos as $video)
                    <video controls playsinline preload="metadata"
                        class="aspect-video w-full rounded-2xl bg-black object-contain">
                        <source src="{{ asset('videos/' . rawurlencode(basename($video))) }}#t=0.1" type="video/mp4">
                    </video>
                @endforeach
            </div>
        </section>
    @endif
@endsection
