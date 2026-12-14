@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

    $mode = $mode ?? 'page';

    $locales = LaravelLocalization::getSupportedLocales();

    $isTranslatable = (bool) $field->translatable;

    /*
    |--------------------------------------------------------------------------
    | Resolve value path
    |--------------------------------------------------------------------------
    */

    if ($mode === 'block') {
        // Global block values
        $valueKey = $field->key;

        $valuePath = "values.{$valueKey}";

        $fieldValue = $values[$valueKey] ?? null;
    } else {
        // Existing page-block values
        $valueKey = $field->id;

        $valuePath = "formValues.{$pivotId}.{$row}.{$field->id}";

        $fieldValue = $formValues[$pivotId][$row][$field->id] ?? null;
    }

    /*
    |--------------------------------------------------------------------------
    | Initialize translated value
    |--------------------------------------------------------------------------
    */

    if ($isTranslatable && !is_array($fieldValue)) {
        $fieldValue = [];

        foreach ($locales as $localeCode => $properties) {
            $fieldValue[$localeCode] = null;
        }
    }
@endphp


@if (!$isTranslatable)

    {{-- ================================================================ --}}
    {{-- NON-TRANSLATABLE                                                 --}}
    {{-- ================================================================ --}}

    <flux:textarea wire:model="{{ $valuePath }}" placeholder="{{ $field->settings['placeholder'] ?? '' }}" />

    <flux:error name="{{ $valuePath }}" />
@else
    {{-- ================================================================ --}}
    {{-- TRANSLATABLE                                                     --}}
    {{-- ================================================================ --}}

    <div class="grid grid-cols-1 md:grid-cols-{{ count($locales) }} gap-2">

        @foreach ($locales as $localeCode => $properties)

            @php
                $flagUrl = config("project.locale_flags.{$localeCode}");
            @endphp

            <div wire:key="textarea-field-{{ $mode }}-{{ $field->key ?? $field->id }}-{{ $localeCode }}"
                class="rounded-lg
                        border border-zinc-200 dark:border-zinc-700
                        bg-zinc-50/50 dark:bg-zinc-800/30
                        p-3
                        space-y-2">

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
                        <img src="{{ $flagUrl }}" alt="{{ $locale }}" class="h-3 w-4 rounded-sm object-cover">
                        ({{ $properties['native'] }})
                    </span>

                </flux:label>


                <flux:textarea wire:model="{{ $valuePath }}.{{ $localeCode }}"
                    id="textarea-input-{{ $mode }}-{{ $field->key ?? $field->id }}-{{ $localeCode }}"
                    placeholder="{{ $field->settings['placeholder'] ?? '' }} ({{ $properties['native'] }})"
                    dir="{{ ($properties['script'] ?? '') === 'Arab' ? 'rtl' : 'ltr' }}" />


                <flux:error name="{{ $valuePath }}.{{ $localeCode }}" />

            </div>
        @endforeach

    </div>

@endif
