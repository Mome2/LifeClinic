<div {{ $attributes }}>
    <article
        class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-teal-300 hover:shadow-lg">

        <p class="text-sm font-medium text-teal-600">
            {{ $package->service->{'name_' . app()->getLocale()} }}
        </p>

        <h3 class="mt-2 text-xl font-bold text-[#102741]">
            {{ $package->{'name_' . app()->getLocale()} }}
        </h3>

        @if ($package->{'description_' . app()->getLocale()})
            <p class="mt-3 text-sm leading-7 text-slate-600">
                {{ $package->{'description_' . app()->getLocale()} }}
            </p>
        @endif

        <div class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-5">
            <span class="text-2xl font-bold text-teal-600">
                {{ $package->quantity }}
            </span>

            <span class="text-sm font-medium text-slate-600">
                {{ $package->unit }}
            </span>
        </div>

        @if ($package->validity_days)
            <p class="mt-3 text-sm text-slate-500">
                {{ $package->validity_days }}
            </p>
        @endif

    </article>
</div>
