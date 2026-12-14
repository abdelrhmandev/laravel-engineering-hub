<div
    x-data="{
        open: false,
        selected: @entangle('pageIds').live
    }"
    class="relative"
>
    <flux:field>

        <flux:heading size="lg">
            {{ __('Assigned Pages') }}
            <span class="text-red-500">*</span>
        </flux:heading>

        <flux:subheading>
            {{ __('Select the page(s) where this block will be displayed.') }}
        </flux:subheading>

        <button
            type="button"
            @click="open = !open"
            class="mt-3 flex w-full items-center justify-between rounded-lg border border-zinc-200 bg-white px-3 py-2.5 text-sm shadow-sm transition hover:border-zinc-300 dark:border-zinc-700 dark:bg-zinc-900"
        >
            <span class="truncate text-zinc-700 dark:text-zinc-200">

                <template x-if="selected.length === 0">
                    <span class="text-zinc-400">
                        {{ __('Select pages...') }}
                    </span>
                </template>

                <template x-if="selected.length === 1">
                    <span>
                        {{ __('1 page selected') }}
                    </span>
                </template>

                <template x-if="selected.length > 1">
                    <span>
                        <span x-text="selected.length"></span>
                        {{ __('pages selected') }}
                    </span>
                </template>

            </span>

            <flux:icon
                name="chevron-down"
                class="size-4 shrink-0"
            />
        </button>

        <div
            x-show="open"
            x-cloak
            @click.outside="open = false"
            class="absolute z-50 mt-2 w-full overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-lg dark:border-zinc-700 dark:bg-zinc-900"
        >

            {{-- Select all --}}
            <div class="flex items-center justify-between border-b border-zinc-100 px-3 py-2 dark:border-zinc-800">

                <button
                    type="button"
                    @click="selected = {{ $pages->pluck('id')->values()->toJson() }}"
                    class="text-xs font-medium text-primary-600 hover:text-primary-700"
                >
                    {{ __('Select all') }}
                </button>

                <button
                    type="button"
                    @click="selected = []"
                    class="text-xs font-medium text-zinc-500 hover:text-zinc-700"
                >
                    {{ __('Clear all') }}
                </button>

            </div>

            {{-- Pages --}}
            <div class="max-h-64 overflow-y-auto p-2">

                @forelse ($pages as $page)

                    @php
                        $title = $page->translate?->title ?? 'Page #' . $page->id;
                    @endphp

                    <label
                        class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 transition hover:bg-zinc-50 dark:hover:bg-zinc-800"
                    >

                        <input
                            type="checkbox"
                            value="{{ $page->id }}"
                            x-model="selected"
                            class="size-4 rounded border-zinc-300 text-primary-600 focus:ring-primary-500"
                        >

                        <span class="flex-1 text-sm text-zinc-700 dark:text-zinc-200">
                            {{ $title }}
                        </span>

                    </label>

                @empty

                    <div class="px-3 py-6 text-center text-sm text-zinc-500">
                        {{ __('No pages available.') }}
                    </div>

                @endforelse

            </div>

            {{-- Done --}}
            <div class="flex justify-end border-t border-zinc-100 px-3 py-2 dark:border-zinc-800">

                <button
                    type="button"
                    @click="open = false"
                    class="text-xs font-medium text-primary-600 hover:text-primary-700"
                >
                    {{ __('Done') }}
                </button>

            </div>

        </div>

        <flux:error name="pageIds" />

        <flux:description>
            {{ __('You must select at least one page.') }}
        </flux:description>

    </flux:field>
</div>
