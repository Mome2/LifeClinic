<section>
    <h2 class="mb-4 text-lg font-bold text-[#102741]">{{ $heading }}</h2>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <x-ui.stat-card :label="$stat['label']" :value="$stat['value']" :icon="$stat['icon']"
                wire:key="stat-{{ $loop->index }}" />
        @endforeach
    </div>
</section>
