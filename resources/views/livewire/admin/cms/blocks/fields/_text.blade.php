@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

    $mode = $mode ?? 'page';

    $locales = LaravelLocalization::getSupportedLocales();

    $isTranslatable = (bool) $field->translatable;
    $isRepeatableField = (bool) $field->repeatable;

    $isRepeatableBlock = $mode === 'page' ? (bool) ($block->is_repeatable ?? false) : false;

    /*
    |--------------------------------------------------------------------------
    | Resolve value path
    |--------------------------------------------------------------------------
    */

    if ($mode === 'block') {
        /*
        |--------------------------------------------------------------------------
        | Global Block mode
        |--------------------------------------------------------------------------
        |
        | Livewire state:
        |
        | values.title.en
        | values.description.en
        | values.vertical_text
        |
        */

        $valueKey = $field->key;

        $valuePath = "values.{$valueKey}";

        $fieldValue = $values[$valueKey] ?? null;
    } else {
        /*
        |--------------------------------------------------------------------------
        | Page Block mode
        |--------------------------------------------------------------------------
        |
        | Existing page-block state:
        |
        | formValues.{pivotId}.{row}.{fieldId}
        |
        */

        $valueKey = $field->id;

        $valuePath = "formValues.{$pivotId}.{$row}.{$field->id}";

        $fieldValue = $formValues[$pivotId][$row][$field->id] ?? null;
    }

    /*
    |--------------------------------------------------------------------------
    | Initialize translatable value
    |--------------------------------------------------------------------------
    */

    if (!$isRepeatableField && $isTranslatable) {
        if (!is_array($fieldValue)) {
            $fieldValue = [];

            foreach ($locales as $localeCode => $properties) {
                $fieldValue[$localeCode] = null;
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Initialize repeatable values
    |--------------------------------------------------------------------------
    */

    $repeatableValues = [];

    if ($isRepeatableField && !$isRepeatableBlock) {
        $repeatableValues = $fieldValue ?? [];

        if (!is_array($repeatableValues)) {
            $repeatableValues = [];
        }
    }
@endphp


{{-- ====================================================================== --}}
{{-- NORMAL FIELD                                                           --}}
{{-- ====================================================================== --}}

@if (!$isRepeatableField)

    {{-- ================================================================== --}}
    {{-- NON-TRANSLATABLE                                                   --}}
    {{-- ================================================================== --}}

    @if (!$isTranslatable)

        <flux:input wire:model="{{ $valuePath }}" placeholder="{{ $field->settings['placeholder'] ?? '' }}" />

        <flux:error name="{{ $valuePath }}" />


        {{-- ================================================================== --}}
        {{-- TRANSLATABLE                                                       --}}
        {{-- ================================================================== --}}
    @else
        <div class="grid grid-cols-1 md:grid-cols-{{ count($locales) }} gap-3">

            @foreach ($locales as $localeCode => $properties)

                @php
                        $flagUrl = config("project.locale_flags.{$localeCode}");
                @endphp

                <div wire:key="text-field-{{ $mode }}-{{ $field->key ?? $field->id }}-{{ $localeCode }}"
                    class="
                        rounded-lg
                        border border-zinc-200 dark:border-zinc-700
                        bg-zinc-50/50 dark:bg-zinc-800/30
                        p-3
                        space-y-2
                    ">

                    {{-- ====================================================== --}}
                    {{-- LANGUAGE LABEL                                        --}}
                    {{-- ====================================================== --}}

                    <flux:field>
                        <flux:label>

                            <span class="inline-flex items-center gap-2">

                                <span>
                                    {{ $field->label }}
                                    @if ($field->required)
                                        <span class="text-red-500">
                                            *
                                        </span>
                                    @endif
                                </span>
                                <img src="{{ $flagUrl }}" alt="{{ $locale }}"
                                    class="h-3 w-4 rounded-sm object-cover">
                                ({{ $properties['native'] }})
                            </span>

                        </flux:label>
                    </flux:field>


                    {{-- ====================================================== --}}
                    {{-- INPUT                                                   --}}
                    {{-- ====================================================== --}}

                    <flux:input wire:model="{{ $valuePath }}.{{ $localeCode }}"
                        id="text-input-{{ $mode }}-{{ $field->key ?? $field->id }}-{{ $localeCode }}"
                        placeholder="{{ $field->settings['placeholder'] ?? '' }}"
                        dir="{{ ($properties['script'] ?? '') === 'Arab' ? 'rtl' : 'ltr' }}" />


                    {{-- ====================================================== --}}
                    {{-- ERROR                                                   --}}
                    {{-- ====================================================== --}}

                    <flux:error name="{{ $valuePath }}.{{ $localeCode }}" />

                </div>
            @endforeach

        </div>

    @endif


    {{-- ====================================================================== --}}
    {{-- REPEATABLE FIELD                                                      --}}
    {{-- ====================================================================== --}}
@elseif ($isRepeatableField && !$isRepeatableBlock)
    <div class="space-y-4">


        {{-- ================================================================== --}}
        {{-- EXISTING VALUES                                                    --}}
        {{-- ================================================================== --}}

        @forelse ($repeatableValues as $index => $value)
            <div wire:key="repeatable-text-{{ $mode }}-{{ $field->key ?? $field->id }}-{{ $index }}"
                class="rounded-xl border border-zinc-200 dark:border-zinc-700
                    bg-white dark:bg-zinc-900 p-4 space-y-4">

                {{-- ========================================================== --}}
                {{-- HEADER                                                     --}}
                {{-- ========================================================== --}}

                <div class="flex items-center justify-between gap-3">

                    <flux:text size="sm" class="font-medium">
                        {{ $field->label }} #{{ $index + 1 }}
                    </flux:text>


                    {{-- ====================================================== --}}
                    {{-- REMOVE BUTTON                                          --}}
                    {{-- ====================================================== --}}

                    @if (count($repeatableValues) > 1)
                        {{-- -------------------------------------------------- --}}
                        {{-- BLOCK MODE                                         --}}
                        {{-- -------------------------------------------------- --}}

                        @if ($mode === 'block')
                            <flux:button type="button" size="sm" variant="ghost" icon="trash"
                                wire:click="removeBlockRepeatableFieldValue(
                                    '{{ $field->key }}',
                                    {{ $index }}
                                )" />

                            {{-- -------------------------------------------------- --}}
                            {{-- PAGE MODE                                          --}}
                            {{-- -------------------------------------------------- --}}
                        @else
                            <flux:button type="button" size="sm" variant="ghost" icon="trash"
                                wire:click="removeRepeatableFieldValue(
                                    {{ $pivotId }},
                                    {{ $row }},
                                    {{ $field->id }},
                                    {{ $index }}
                                )" />
                        @endif
                    @endif

                </div>


                {{-- ========================================================== --}}
                {{-- NON-TRANSLATABLE REPEATABLE ITEM                          --}}
                {{-- ========================================================== --}}

                @if (!$isTranslatable)
                    <flux:input wire:model="{{ $valuePath }}.{{ $index }}"
                        placeholder="{{ $field->settings['placeholder'] ?? '' }}" />

                    <flux:error name="{{ $valuePath }}.{{ $index }}" />


                    {{-- ====================================================== --}}
                    {{-- TRANSLATABLE REPEATABLE ITEM                          --}}
                    {{-- ====================================================== --}}
                @else
                    <div class="grid grid-cols-1 md:grid-cols-{{ count($locales) }} gap-3">

                        @foreach ($locales as $localeCode => $properties)
                            <div wire:key="repeatable-text-locale-{{ $mode }}-{{ $field->key ?? $field->id }}-{{ $index }}-{{ $localeCode }}"
                                class="space-y-2">

                                {{-- ========================================== --}}
                                {{-- LANGUAGE LABEL                            --}}
                                {{-- ========================================== --}}

                                <flux:label>

                                    <span class="inline-flex items-center gap-2">



                                        <span>
                                            {{ $properties['native'] }}
                                        </span>

                                        @if ($field->required)
                                            <span class="text-red-500">*</span>
                                        @endif

                                    </span>

                                </flux:label>


                                {{-- ========================================== --}}
                                {{-- INPUT                                     --}}
                                {{-- ========================================== --}}

                                <flux:input wire:model="{{ $valuePath }}.{{ $index }}.{{ $localeCode }}"
                                    id="repeatable-text-input-{{ $mode }}-{{ $field->key ?? $field->id }}-{{ $index }}-{{ $localeCode }}"
                                    placeholder="{{ $field->settings['placeholder'] ?? '' }}"
                                    dir="{{ ($properties['script'] ?? '') === 'Arab' ? 'rtl' : 'ltr' }}" />


                                {{-- ========================================== --}}
                                {{-- ERROR                                     --}}
                                {{-- ========================================== --}}

                                <flux:error name="{{ $valuePath }}.{{ $index }}.{{ $localeCode }}" />

                            </div>
                        @endforeach

                    </div>
                @endif

            </div>

        @empty

            {{-- ============================================================ --}}
            {{-- NO VALUES                                                    --}}
            {{-- ============================================================ --}}

            <div
                class="
                    rounded-lg
                    border border-dashed
                    border-zinc-300 dark:border-zinc-700
                    px-4 py-5
                    text-center
                ">

                <flux:text size="sm" variant="muted">
                    No {{ strtolower($field->label) }} added yet.
                </flux:text>

            </div>
        @endforelse


        {{-- ================================================================== --}}
        {{-- ADD VALUE                                                          --}}
        {{-- ================================================================== --}}

        <div class="pt-1">

            {{-- -------------------------------------------------------------- --}}
            {{-- BLOCK MODE                                                      --}}
            {{-- -------------------------------------------------------------- --}}

            @if ($mode === 'block')
                <flux:button type="button" size="sm" variant="outline" icon="plus"
                    wire:click="addBlockRepeatableFieldValue('{{ $field->key }}')" wire:loading.attr="disabled"
                    wire:target="addBlockRepeatableFieldValue">
                    Add {{ $field->label }}
                </flux:button>


                {{-- -------------------------------------------------------------- --}}
                {{-- PAGE MODE                                                       --}}
                {{-- -------------------------------------------------------------- --}}
            @else
                <flux:button type="button" size="sm" variant="outline" icon="plus"
                    wire:click="addRepeatableFieldValue(
                        {{ $pivotId }},
                        {{ $row }},
                        {{ $field->id }}
                    )"
                    wire:loading.attr="disabled" wire:target="addRepeatableFieldValue">
                    Add {{ $field->label }}
                </flux:button>
            @endif

        </div>

    </div>

@endif
