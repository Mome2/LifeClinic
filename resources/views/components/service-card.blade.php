<div {{ $attributes }}>
    <article
        class="group h-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-teal-200 hover:shadow-lg">

        <div
            class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 text-teal-700 transition group-hover:bg-teal-600 group-hover:text-white">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
            </svg>
        </div>

        <h3 class="text-lg font-bold text-[#102741]">
            {{ $service->{'name_' . app()->getLocale()} }}
        </h3>

        @if ($service->{'description_' . app()->getLocale()})
            <p class="mt-3 text-sm leading-7 text-slate-600">
                {{ $service->{'description_' . app()->getLocale()} }}
            </p>
        @endif

    </article>
</div>
