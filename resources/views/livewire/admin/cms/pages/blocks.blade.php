@php
    /*
    |--------------------------------------------------------------------------
    | Normalize block IDs
    |--------------------------------------------------------------------------
    */

    $blockOrderIds = collect($blockOrder ?? [])
        ->map(fn ($id) => (int) $id)
        ->values()
        ->toArray();

    $selectedBlockIds = collect($selectedBlocks ?? [])
        ->map(fn ($id) => (int) $id)
        ->values()
        ->toArray();

    /*
    |--------------------------------------------------------------------------
    | Existing blocks
    |--------------------------------------------------------------------------
    */

    $pageBlocks = collect($blocks ?? [])
        ->filter(
            fn ($block) => in_array(
                (int) $block->id,
                $blockOrderIds,
                true
            )
        )
        ->sortBy(
            fn ($block) => array_search(
                (int) $block->id,
                $blockOrderIds,
                true
            )
        )
        ->values();

    /*
    |--------------------------------------------------------------------------
    | Available blocks
    |--------------------------------------------------------------------------
    */

    $availableBlocks = collect($blocks ?? [])
        ->filter(
            fn ($block) => ! in_array(
                (int) $block->id,
                $selectedBlockIds,
                true
            )
        )
        ->values();
@endphp


{{-- ========================================================= --}}
{{-- Blocks --}}
{{-- ========================================================= --}}

<flux:card>

    <div class="space-y-5">

        <flux:field>

            {{-- ========================================================= --}}
            {{-- Blocks Header --}}
            {{-- ========================================================= --}}

            <div class="flex items-center justify-between gap-3">

                <flux:label>
                    {{ __('Blocks') }}
                </flux:label>


                {{-- Add Blocks --}}
                @if ($availableBlocks->isNotEmpty())

                    <flux:modal.trigger name="add-blocks">

                        <flux:button
                            type="button"
                            variant="primary"
                            size="sm"
                            icon="plus"
                        >
                            {{ __('Add Blocks') }}
                        </flux:button>

                    </flux:modal.trigger>

                @endif

            </div>


            {{-- ========================================================= --}}
            {{-- Existing Blocks --}}
            {{-- ========================================================= --}}

            <div
                x-data
                x-sort="$wire.reorderBlock($item, $position)"
                class="mt-3 max-h-96 w-full min-w-0 space-y-2 overflow-y-auto pe-1"
            >

                @forelse ($pageBlocks as $block)

                    <div
                        x-sort:item="{{ $block->id }}"
                        wire:key="page-block-{{ $block->id }}"
                        class="flex w-full min-w-0 items-center gap-3 rounded-xl border border-zinc-200 bg-white px-3 py-3 transition hover:border-zinc-300 hover:shadow-sm dark:border-zinc-700 dark:bg-zinc-800/50 dark:hover:border-zinc-600"
                    >

                        {{-- Drag Handle --}}
                        <button
                            type="button"
                            x-sort:handle
                            class="shrink-0 cursor-grab text-zinc-400 hover:text-zinc-600 active:cursor-grabbing dark:text-zinc-500 dark:hover:text-zinc-300"
                            title="{{ __('Drag to reorder') }}"
                        >
                            <flux:icon
                                name="bars-3"
                                variant="mini"
                            />
                        </button>


                        {{-- Block Information --}}
                        <div class="min-w-0 flex-1">

                            <div class="truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">
                                {{ $block->getTranslatedTitle('en') }}
                            </div>

                            <div class="mt-0.5 text-xs text-zinc-400 dark:text-zinc-500">
                                {{ $block->type }}
                            </div>

                        </div>


                        {{-- Edit --}}
                        <flux:button
                            href="{{ route('admin.blocks.index', [
                                'blockId' => $block->id,
                            ]) }}"
                            variant="subtle"
                            size="sm"
                            icon="pencil-square"
                        >
                            {{ __('Edit') }}
                        </flux:button>


                        {{-- Remove --}}
                        <flux:button
                            type="button"
                            variant="ghost"
                            size="sm"
                            icon="x-mark"
                            wire:click="removeBlock({{ $block->id }})"
                            wire:confirm="{{ __('Remove this block from the page?') }}"
                            class="shrink-0 text-zinc-400 hover:text-red-500 dark:hover:text-red-400"
                            title="{{ __('Remove block') }}"
                        />

                    </div>

                @empty

                    <div class="rounded-xl border border-dashed border-zinc-300 px-4 py-8 text-center dark:border-zinc-700">

                        <flux:subheading>
                            {{ __('No blocks assigned to this page.') }}
                        </flux:subheading>

                    </div>

                @endforelse

            </div>


            {{-- ========================================================= --}}
            {{-- All Blocks Added --}}
            {{-- ========================================================= --}}

            @if ($availableBlocks->isEmpty())

                <div class="border-t border-zinc-200 pt-4 dark:border-zinc-700">

                    <div class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">

                        <flux:icon
                            name="check-circle"
                            variant="mini"
                        />

                        {{ __('All available blocks have been added to this page.') }}

                    </div>

                </div>

            @endif


            <flux:error name="selectedBlocks" />

        </flux:field>

    </div>

</flux:card>


{{-- ========================================================= --}}
{{-- Add Blocks Modal --}}
{{-- ========================================================= --}}

<flux:modal
    name="add-blocks"
    class="md:w-[600px]"
>

    <div class="space-y-6">

        {{-- Header --}}
        <div>

            <flux:heading size="lg">
                {{ __('Add Blocks') }}
            </flux:heading>

            <flux:subheading class="mt-1">
                {{ __('Select one or more blocks to add to this page.') }}
            </flux:subheading>

        </div>


        {{-- ========================================================= --}}
        {{-- Available Blocks --}}
        {{-- ========================================================= --}}

        <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700">

            <div class="max-h-80 overflow-y-auto">

                @foreach ($availableBlocks as $availableBlock)

                    <label
                        wire:key="available-block-{{ $availableBlock->id }}"
                        class="flex cursor-pointer items-center gap-3 border-b border-zinc-100 px-4 py-3 last:border-b-0 hover:bg-zinc-50 dark:border-zinc-700/70 dark:hover:bg-zinc-800"
                    >

                        <flux:checkbox
                            wire:model="blockToAdd"
                            value="{{ $availableBlock->id }}"
                        />

                        <div class="min-w-0 flex-1">

                            <div class="truncate text-sm font-medium text-zinc-800 dark:text-zinc-100">
                                {{ $availableBlock->getTranslatedTitle('en') }}
                            </div>

                            <div class="mt-0.5 text-xs text-zinc-400 dark:text-zinc-500">
                                {{ $availableBlock->type }}
                            </div>

                        </div>

                    </label>

                @endforeach

            </div>

        </div>


        <flux:error name="blockToAdd" />


        {{-- ========================================================= --}}
        {{-- Modal Actions --}}
        {{-- ========================================================= --}}

        <div class="flex justify-end gap-2">

            <flux:modal.close>

                <flux:button
                    type="button"
                    variant="ghost"
                >
                    {{ __('Cancel') }}
                </flux:button>

            </flux:modal.close>


            <flux:button
                type="button"
                variant="primary"
                icon="plus"
                wire:click="addBlock"
                wire:loading.attr="disabled"
                wire:target="addBlock"
            >

                <span wire:loading.remove wire:target="addBlock">
                    {{ __('Add Blocks') }}
                </span>

                <span wire:loading wire:target="addBlock">
                    {{ __('Adding...') }}
                </span>

            </flux:button>

        </div>

    </div>

</flux:modal>
