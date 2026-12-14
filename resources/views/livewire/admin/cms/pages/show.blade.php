<div class="space-y-6">

    {{-- PAGE TITLE --}}
    <div>
        <flux:heading size="xl">
            {{ $page->translate->title }}
        </flux:heading>

        <flux:text variant="muted">
            {{ __('Manage block values for this page.') }}
        </flux:text>
    </div>


    {{-- PAGE BLOCKS --}}
    <div class="space-y-4">

        @forelse ($page->blocks as $block)

            @php
                $pivot = $block->pivot;
                $rows = $formValues[$pivot->id] ?? [];
            @endphp


            {{-- ============================================================
                BLOCK
            ============================================================= --}}
            <flux:card
                wire:key="block-{{ $pivot->id }}"
                class="overflow-hidden border border-zinc-200
                       dark:border-zinc-700 rounded-xl shadow-sm"
            >

                {{-- ========================================================
                    BLOCK HEADER
                ========================================================= --}}
                <div class="flex items-start justify-between gap-4">

                    {{-- LEFT --}}
                    <div class="flex items-start gap-3 min-w-0">

                        {{-- ==================================================
                            REORDER ARROWS
                        ================================================== --}}
                        <div class="flex flex-col gap-0.5 pt-0.5 shrink-0">

                            {{-- UP --}}
                            <flux:button
                                wire:click="moveBlockUp({{ $pivot->id }})"
                                variant="ghost"
                                size="xs"
                                icon="chevron-up"
                                :disabled="$loop->first"
                                wire:loading.attr="disabled"
                                wire:target="moveBlockUp({{ $pivot->id }})"
                                title="{{ __('Move Up') }}"
                            />

                            {{-- DOWN --}}
                            <flux:button
                                wire:click="moveBlockDown({{ $pivot->id }})"
                                variant="ghost"
                                size="xs"
                                icon="chevron-down"
                                :disabled="$loop->last"
                                wire:loading.attr="disabled"
                                wire:target="moveBlockDown({{ $pivot->id }})"
                                title="{{ __('Move Down') }}"
                            />

                        </div>


                        {{-- ==================================================
                            BLOCK INFO
                        ================================================== --}}
                        <div class="space-y-2 min-w-0">

                            <div class="flex items-center gap-3">

                                <flux:heading size="lg">
                                    {{ __('Block Title') }}
                                </flux:heading>

                                @if ($block->is_repeatable)

                                    <flux:badge color="purple">
                                        {{ __('Repeatable') }}
                                    </flux:badge>

                                @endif

                            </div>


                            {{-- ==================================================
                                LANGUAGES
                            ================================================== --}}
                            @foreach (\Mcamara\LaravelLocalization\Facades\LaravelLocalization::getSupportedLocales() as $localeCode => $properties)

                                @php
                                    $flagUrl = config("project.locale_flags.{$localeCode}");
                                @endphp

                                <div class="flex items-center gap-2">

                                    @if ($flagUrl)

                                        <img
                                            src="{{ $flagUrl }}"
                                            class="w-4 h-3 object-cover rounded-sm"
                                            alt="{{ $properties['native'] }}"
                                        >

                                    @endif

                                    <span class="text-sm text-zinc-500">
                                        {{ $properties['native'] }}:
                                    </span>

                                    <span>
                                        {{ $block->title[$localeCode] ?? '-' }}
                                    </span>

                                </div>

                            @endforeach

                        </div>

                    </div>


                    {{-- ========================================================
                        SAVE
                    ========================================================= --}}
                    @if (count($block->fields))

                        <flux:button
                            wire:click="saveBlock({{ $pivot->id }})"
                            variant="primary"
                            size="sm"
                            wire:loading.attr="disabled"
                            wire:target="saveBlock({{ $pivot->id }})"
                        >

                            <span
                                wire:loading.remove
                                wire:target="saveBlock({{ $pivot->id }})"
                            >
                                {{ __('Save') }} {{ $block->title[$localeCode] ?? '-' }}
                            </span>

                            <span
                                wire:loading
                                wire:target="saveBlock({{ $pivot->id }})"
                            >
                                {{ __('Saving...') }}
                            </span>

                        </flux:button>

                    @endif

                </div>


                {{-- ========================================================
                    DIVIDER
                ========================================================= --}}
                @if (count($block->fields))

                    <div class="border-t border-zinc-200
                                dark:border-zinc-700 mt-4 pt-4">

                        {{-- ==================================================
                            REPEATABLE BLOCK
                        ================================================== --}}
                        @if ($block->is_repeatable)

                            <div class="space-y-4">

                                @foreach ($rows as $rowIndex => $rowFields)

                                    <div
                                        wire:key="block-{{ $pivot->id }}-row-{{ $rowIndex }}"
                                        class="border border-zinc-200
                                               dark:border-zinc-700
                                               rounded-xl p-4 space-y-4"
                                    >

                                        {{-- ROW HEADER --}}
                                        <div class="flex items-center justify-between">

                                            <span class="text-sm font-medium text-zinc-500">
                                                {{ __('Row') }} #{{ $loop->iteration }}
                                            </span>


                                            @if (count($rows) > 1)

                                                <flux:button
                                                    wire:click="confirmDelete(
                                                        {{ $pivot->id }},
                                                        {{ $rowIndex }}
                                                    )"
                                                    size="sm"
                                                    variant="ghost"
                                                    icon="trash"
                                                    class="text-red-400"
                                                />

                                            @endif

                                        </div>


                                        {{-- ROW FIELDS --}}
                                        <div class="grid grid-cols-1 gap-4">

                                            @foreach ($block->fields as $field)

                                                @include(
                                                    'livewire.admin.cms.blocks._field',
                                                    [
                                                        'field' => $field,
                                                        'pivotId' => $pivot->id,
                                                        'row' => $rowIndex,
                                                    ]
                                                )

                                            @endforeach

                                        </div>

                                    </div>

                                @endforeach


                                {{-- ADD ROW --}}
                                <flux:button
                                    wire:click="addRow({{ $pivot->id }})"
                                    variant="ghost"
                                    icon="plus"
                                    class="w-full border border-dashed
                                           border-zinc-300
                                           dark:border-zinc-600"
                                >
                                    {{ __('Add Row') }}
                                </flux:button>

                            </div>


                        {{-- ==================================================
                            NORMAL BLOCK
                        ================================================== --}}
                        @else

                            <div class="grid grid-cols-1 gap-4">

                                @foreach ($block->fields as $field)

                                    @include(
                                        'livewire.admin.cms.blocks._field',
                                        [
                                            'field' => $field,
                                            'pivotId' => $pivot->id,
                                            'row' => 0,
                                        ]
                                    )

                                @endforeach

                            </div>

                        @endif

                    </div>

                @else

                    {{-- ======================================================
                        NO FIELDS
                    ====================================================== --}}
                    <div class="border-t border-zinc-200
                                dark:border-zinc-700 mt-4">

                        <div class="flex flex-col items-center
                                    justify-center gap-3 py-8 text-center">

                            <flux:subheading>
                                {{ __('No fields found in this block .. Add Field') }}
                            </flux:subheading>

                            <flux:button
                                size="sm"
                                variant="primary"
                                icon="arrow-path"
                                href="{{ route('admin.blocks.fields', $block->id) }}"
                            >
                                {{ __('Sync Now') }}
                            </flux:button>

                        </div>

                    </div>

                @endif

            </flux:card>


        @empty

            {{-- ============================================================
                EMPTY
            ============================================================= --}}
            <flux:card
                class="flex flex-col items-center
                       justify-center text-center
                       border-dashed border-2"
            >

                <p class="text-center text-zinc-400 py-8">
                    {{ __('No blocks attached to this page yet.') }}
                </p>

                <flux:button
                    variant="primary"
                    icon="arrow-path"
                    href="{{ route('admin.pages.edit', $page) }}"
                >
                    {{ __('Manage Blocks') }}
                </flux:button>

            </flux:card>

        @endforelse

    </div>


    {{-- ================================================================
        DELETE ROW MODAL
    ================================================================ --}}
    <flux:modal wire:model="showDeleteModal">

        <div class="space-y-4">

            <flux:heading size="lg">
                {{ __('Confirm Delete') }}
            </flux:heading>

            <p class="text-sm text-zinc-500">
                {{ __('Are you sure you want to delete this row?') }}
            </p>

            <div class="flex justify-end gap-2">

                <flux:button
                    variant="ghost"
                    wire:click="resetDeleteState"
                >
                    {{ __('Cancel') }}
                </flux:button>

                <flux:button
                    variant="danger"
                    wire:click="deleteRow"
                >
                    {{ __('Delete') }}
                </flux:button>

            </div>

        </div>

    </flux:modal>

</div>
