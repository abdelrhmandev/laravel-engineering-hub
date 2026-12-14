@php
    $translatable = (bool) $field->translatable;
    $repeatable = (bool) $field->repeatable;

    $supportedLocales = \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getSupportedLocales();
    $locales = array_keys($supportedLocales);
@endphp

@if ($translatable && $repeatable)
    @include('livewire.admin.cms.blocks.fields.repeaters._number', [
        'field' => $field,
        'values' => $values,
        'mode' => $mode,
        'locales' => $locales,
        'supportedLocales' => $supportedLocales,
    ])
@elseif ($translatable)
    <div class="grid grid-cols-12 gap-4">

        {{-- Prefix --}}
        <div class="col-span-12 md:col-span-3">

            <flux:input label="Prefix"
                wire:model="values.{{ $field->key }}.{{ $locale }}.prefix" />

        </div>

        {{-- Number --}}
        <div class="col-span-12 md:col-span-4">

            <flux:input type="number" label="Number"
                wire:model="values.{{ $field->key }}.{{ $locale }}.number" />

        </div>

        {{-- Suffix --}}
        <div class="col-span-12 md:col-span-5">

            <flux:input label="Suffix"
                wire:model="values.{{ $field->key }}.{{ $locale }}.suffix" />

        </div>

    </div>


    {{-- Translatable number --}}
@elseif ($repeatable)
    {{-- Repeatable number --}}
@else
    <div class="grid grid-cols-12 gap-4">

        {{-- Prefix --}}
        <div class="col-span-12 md:col-span-3">

            <flux:input label="Prefix" wire:model="values.{{ $field->key }}.prefix" />

        </div>

        {{-- Number --}}
        <div class="col-span-12 md:col-span-4">

            <flux:input type="number" label="Number" wire:model="values.{{ $field->key }}.number" />

        </div>

        {{-- Suffix --}}
        <div class="col-span-12 md:col-span-5">

            <flux:input label="Suffix" wire:model="values.{{ $field->key }}.suffix" />

        </div>

    </div>
@endif
