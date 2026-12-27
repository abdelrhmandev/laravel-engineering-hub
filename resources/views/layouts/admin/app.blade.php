<x-layouts::admin.app.sidebar :title="$title ?? null">
    <flux:main class="min-w-0">

        <div class="mb-6 flex min-w-0 flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0 flex-1">
                <livewire:admin.breadcrumbs />
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <flux:button href="{{ url('/') }}" target="_blank" variant="subtle" icon="arrow-top-right-on-square">
                    Live Site
                </flux:button>

                <flux:button x-data x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'"
                    variant="subtle" square title="Toggle theme">
                    <flux:icon x-show="$flux.appearance === 'dark'" name="sun" class="size-5" />
                    <flux:icon x-show="$flux.appearance !== 'dark'" name="moon" class="size-5" />
                </flux:button>
            </div>
        </div>


        {{ $slot }}
    </flux:main>
</x-layouts::admin.app.sidebar>
