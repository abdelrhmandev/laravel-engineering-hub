<div class="w-full">

    <flux:card class="w-full space-y-8">

        {{-- ============================================================ --}}
        {{-- HEADER --}}
        {{-- ============================================================ --}}


        <div class="flex items-start justify-between gap-4">
            <div class="space-y-1">





                <flux:heading size="xl">
                    @if ($editingId)
                        @if (auth('admin')->user()?->can('blocks.edit'))
                            {{ __('Edit Block') }}
                        @endif

                        @if (auth('admin')->user()?->can('blocks.create'))
                            {{ __('Add Block') }}
                        @endif
                    @endif

                </flux:heading>

                <flux:subheading>

                    @if ($editingId)
                        @if (auth('admin')->user()?->can('blocks.edit'))
                            {{ __('Manage the block details and content.') }}
                        @endif
                        @if (auth('admin')->user()?->can('blocks.create'))
                            {{ __('Create a new block.') }}
                        @endif
                    @endif
                </flux:subheading>








            </div>
            @if (auth('admin')->user()?->can('blocks.index'))
                <flux:button type="button" variant="ghost" icon="list-bullet" href="{{ route('admin.blocks.list') }}">
                    {{ __('List blocks') }}
                </flux:button>
            @endif

        </div>




        {{-- ============================================================ --}}
        {{-- BLOCK DETAILS --}}
        {{-- ============================================================ --}}

        <div class="w-full space-y-6">

            <div class="space-y-1">

                <flux:heading size="lg">
                    {{ __('Block Details') }}
                </flux:heading>

                <flux:subheading>
                    {{ __('Basic information about this block.') }}
                </flux:subheading>

            </div>


            {{-- ======================================================== --}}
            {{-- TITLES --}}
            {{-- ======================================================== --}}

            <div class="w-full space-y-5">

                @foreach ($this->locales() as $locale)
                    @php
                        $localeInfo =
                            \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getSupportedLocales()[$locale] ??
                            [];

                        $localeName = $localeInfo['native'] ?? strtoupper($locale);

                        $flagUrl = config("project.locale_flags.{$locale}");
                    @endphp

                    <flux:field>

                        <flux:label>

                            <span class="inline-flex items-center gap-2">

                                <span>
                                    {{ __('Title') }}
                                    @if ($flagUrl)
                                        <span class="text-red-500">
                                            *
                                        </span>
                                    @endif
                                </span>
                                <img src="{{ $flagUrl }}" alt="{{ $locale }}"
                                    class="h-3 w-4 rounded-sm object-cover">
                                ({{ $localeName }})
                            </span>

                        </flux:label>

                        <flux:input wire:model="title.{{ $locale }}"
                            placeholder="{{ __('Enter block title') }}" />

                        <flux:error name="title.{{ $locale }}" />

                    </flux:field>
                @endforeach

            </div>


            {{-- ======================================================== --}}
            {{-- BLOCK TYPE --}}
            {{-- ======================================================== --}}

            <flux:field>

                <flux:label>
                    {{ __('Block Type') }}

                    <span class="text-red-500 ms-1">
                        *
                    </span>
                </flux:label>

                <flux:select wire:model="type" :disabled="$editingId !== null">

                    @foreach (config('project.app.blocks_types', []) as $key => $blockType)
                        <flux:select.option value="{{ $key }}">
                            {{ $blockType['label'] ?? $key }}
                        </flux:select.option>
                    @endforeach

                </flux:select>

                @if (!$editingId)
                    <flux:error name="type" />
                @endif

            </flux:field>


            {{-- ======================================================== --}}
            {{-- SETTINGS --}}
            {{-- ======================================================== --}}

            <div class="flex flex-wrap gap-x-8 gap-y-4">
                <flux:checkbox wire:model="is_sidebar" label="{{ __('Show in Sidebar') }}" />
            </div>

        </div>


        {{-- ============================================================ --}}
        {{-- BLOCK DETAILS ACTION --}}
        {{-- ============================================================ --}}

        @if (!$editingId)
            <div class="flex items-center justify-end gap-3 border-t border-zinc-200 pt-6 dark:border-zinc-700">

                <flux:button type="button" variant="ghost" href="{{ route('admin.blocks.index') }}">
                    {{ __('Cancel') }}
                </flux:button>

                <flux:button type="button" variant="primary" wire:click="saveBlock" wire:loading.attr="disabled"
                    wire:target="saveBlock">

                    <span wire:loading.remove wire:target="saveBlock">
                        {{ __('Save Block') }}
                    </span>

                    <span wire:loading wire:target="saveBlock">
                        {{ __('Saving...') }}
                    </span>

                </flux:button>

            </div>
        @endif


        {{-- ============================================================ --}}
        {{-- BLOCK CONTENT --}}
        {{-- ============================================================ --}}

        @if ($editingId)

            <div class="border-t border-zinc-200 pt-8 dark:border-zinc-700"></div>


            <div class="w-full space-y-6">

                <div class="space-y-1">

                    <flux:heading size="lg">
                        {{ __('Block Content') }}
                    </flux:heading>

                    <flux:subheading>
                        {{ __('Enter the content for this block.') }}
                    </flux:subheading>

                </div>


                @if ($is_repeatable)
                    @include('livewire.admin.cms.blocks.types.repeater', [
                        'fields' => $fields,
                        'values' => $values,
                        'blockId' => $editingId,
                    ])

                    @include('livewire.admin.cms.blocks.select-page')

                    {{-- ==================================================== --}}
                    {{-- GENERATED FIELDS --}}
                    {{-- ==================================================== --}}
                @else
                    @if ($fields->isNotEmpty())

                        <div class="w-full space-y-6">

                            @foreach ($fields as $field)
                                <div wire:key="block-field-{{ $field->id }}"
                                    class="w-full rounded-xl border border-zinc-200 p-5 dark:border-zinc-700">

                                    @include('livewire.admin.cms.blocks._field', [
                                        'field' => $field,
                                        'mode' => 'block',
                                        'blockId' => $editingId,
                                        'pivotId' => null,
                                        'row' => 0,
                                        'values' => $this->values,
                                        'formValues' => [],
                                    ])

                                </div>
                            @endforeach

                        </div>
                        @include('livewire.admin.cms.blocks.select-page')
                    @else
                        <div
                            class="rounded-xl border border-dashed border-zinc-300 p-8 text-center dark:border-zinc-700">

                            <flux:text variant="muted">
                                {{ __('No fields are available for this block type.') }}
                            </flux:text>

                        </div>

                    @endif
                @endif





            </div>


            {{-- ======================================================== --}}
            {{-- CONTENT ACTIONS --}}
            {{-- ======================================================== --}}

            <div class="flex items-center justify-end gap-3 border-t border-zinc-200 pt-6 dark:border-zinc-700">

                <flux:button type="button" variant="ghost" href="{{ route('admin.blocks.index') }}">
                    {{ __('Cancel') }}
                </flux:button>

                <flux:button type="button" variant="primary" wire:click="saveContent" wire:loading.attr="disabled"
                    wire:target="saveContent">

                    <span wire:loading.remove wire:target="saveContent">
                        {{ __('Save Content') }}
                    </span>

                    <span wire:loading wire:target="saveContent">
                        {{ __('Saving...') }}
                    </span>

                </flux:button>

            </div>

        @endif

    </flux:card>

</div>
