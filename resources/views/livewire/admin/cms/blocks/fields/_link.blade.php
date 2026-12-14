@php
    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

    $locales = LaravelLocalization::getSupportedLocales();

    $mode = $mode ?? 'page';

    $isTranslatable = (bool) ($field->translatable ?? false);

    /*
    |--------------------------------------------------------------------------
    | Resolve value path
    |--------------------------------------------------------------------------
    */

    if ($mode === 'block') {
        /*
        |--------------------------------------------------------------------------
        | Global Block
        |--------------------------------------------------------------------------
        |
        | values.primary_link
        | values.secondary_link
        |
        */
        $basePath = "values.{$field->key}";
    } else {
        /*
        |--------------------------------------------------------------------------
        | Page Block
        |--------------------------------------------------------------------------
        */
        $basePath = "formValues.{$pivotId}.{$row}.{$field->id}";
    }

    /*
    |--------------------------------------------------------------------------
    | Default target
    |--------------------------------------------------------------------------
    */

    $target = $field->settings['target'] ?? '_self';
@endphp


@if ($isTranslatable)

    {{-- ================================================================ --}}
    {{-- TRANSLATABLE LINK                                                --}}
    {{-- ================================================================ --}}

    <div class="space-y-4">

        @foreach ($locales as $localeCode => $properties)

               @php
                     $flagUrl = config("project.locale_flags.{$localeCode}");
                @endphp

            <div wire:key="link-field-{{ $mode }}-{{ $field->key ?? $field->id }}-{{ $localeCode }}"
                class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- ==================================================== --}}
                {{-- LINK TEXT                                             --}}
                {{-- ==================================================== --}}

                <flux:field>

                    <flux:label>


                        <span class="inline-flex items-center gap-2">

                            <span>
                                {{ __('Link Text') }}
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

                    <flux:input wire:model="{{ $basePath }}.text.{{ $localeCode }}"
                        placeholder="{{ __('Link Text') }} ({{ $properties['native'] }})"
                        dir="{{ ($properties['script'] ?? '') === 'Arab' ? 'rtl' : 'ltr' }}" />

                    <flux:error name="{{ $basePath }}.text.{{ $localeCode }}" />

                </flux:field>


                {{-- ==================================================== --}}
                {{-- URL                                                   --}}
                {{-- ==================================================== --}}

                <flux:field>
                    <flux:label>
                        <span class="inline-flex items-center gap-2">
                            <span>
                                {{ __('Link Location') }}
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

                    <flux:input wire:model="{{ $basePath }}.url.{{ $localeCode }}"
                        placeholder="https://example.com" type="url" dir="ltr" />

                    <flux:error name="{{ $basePath }}.url.{{ $localeCode }}" />

                </flux:field>

            </div>
        @endforeach


        {{-- ============================================================ --}}
        {{-- TARGET                                                        --}}
        {{-- ============================================================ --}}

        <flux:field>

            <flux:label>
                {{ __('Target') }}
            </flux:label>

            <flux:select wire:model="{{ $basePath }}.target">
                <flux:select.option value="_self">
                    {{ __('Same Window') }}
                </flux:select.option>

                <flux:select.option value="_blank">
                    {{ __('New Window') }}
                </flux:select.option>
            </flux:select>

            <flux:error name="{{ $basePath }}.target" />

        </flux:field>

    </div>
@else
    {{-- ================================================================ --}}
    {{-- NON-TRANSLATABLE LINK                                            --}}
    {{-- ================================================================ --}}

    <div wire:key="link-field-{{ $mode }}-{{ $field->key ?? $field->id }}"
        class="grid grid-cols-1 md:grid-cols-3 gap-4">

        {{-- ============================================================ --}}
        {{-- LINK TEXT                                                     --}}
        {{-- ============================================================ --}}

        <flux:field>

            <flux:label>
                {{ __('Link Text') }}

                @if ($field->required)
                    <span class="text-red-400">*</span>
                @endif
            </flux:label>

            <flux:input wire:model="{{ $basePath }}.text" placeholder="{{ __('Link Text') }}" />

            <flux:error name="{{ $basePath }}.text" />

        </flux:field>


        {{-- ============================================================ --}}
        {{-- URL                                                           --}}
        {{-- ============================================================ --}}

        <flux:field>

            <flux:label>
                {{ __('Link Location') }}
            </flux:label>

            <flux:input wire:model="{{ $basePath }}.url" placeholder="https://example.com" type="url"
                dir="ltr" />

            <flux:error name="{{ $basePath }}.url" />

        </flux:field>


        {{-- ============================================================ --}}
        {{-- TARGET                                                        --}}
        {{-- ============================================================ --}}

        <flux:field>

            <flux:label>
                {{ __('Target') }}
            </flux:label>

            <flux:select wire:model="{{ $basePath }}.target">
                <flux:select.option value="_self">
                    {{ __('Same Window') }}
                </flux:select.option>

                <flux:select.option value="_blank">
                    {{ __('New Window') }}
                </flux:select.option>
            </flux:select>

            <flux:error name="{{ $basePath }}.target" />

        </flux:field>

    </div>

@endif
