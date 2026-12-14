@php
    $value = $values[$field->key] ?? [];
@endphp

<div class="space-y-6">

    @foreach ($locales as $locale)

        <div
            wire:key="number-locale-{{ $field->id }}-{{ $locale }}"
            class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700"
        >

            {{-- Locale --}}
            <div class="mb-4">
                <strong>
                    {{ $supportedLocales[$locale]['native'] ?? strtoupper($locale) }}
                </strong>
            </div>

            {{-- Rows --}}
            <div class="space-y-4">

                @foreach (($value[$locale] ?? []) as $index => $item)

                    <div
                        wire:key="number-row-{{ $field->id }}-{{ $locale }}-{{ $index }}"
                        class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700"
                    >

                        <div class="grid grid-cols-12 gap-4">

                            {{-- Prefix --}}
                            <div class="col-span-12 md:col-span-3">
                                <flux:input
                                    label="Prefix"
                                    wire:model="values.{{ $field->key }}.{{ $locale }}.{{ $index }}.prefix"
                                />
                            </div>

                            {{-- Number --}}
                            <div class="col-span-12 md:col-span-4">
                                <flux:input
                                    type="number"
                                    label="Number"
                                    wire:model="values.{{ $field->key }}.{{ $locale }}.{{ $index }}.number"
                                />
                            </div>

                            {{-- Suffix --}}
                            <div class="col-span-12 md:col-span-5">
                                <flux:input
                                    label="Suffix"
                                    wire:model="values.{{ $field->key }}.{{ $locale }}.{{ $index }}.suffix"
                                />
                            </div>

                        </div>

                        {{-- Delete --}}
                        @if ($mode === 'block')
                            <div class="mt-4">
 <flux:button
            type="button"
            size="sm"
            variant="danger"
            icon="trash"
            wire:click="removeRepeatableBlockFieldValue({{ Js::from($field->key) }}, {{ Js::from($locale) }}, {{ $index }})"
        >
            Remove
        </flux:button>
                            </div>
                        @endif

                    </div>

                @endforeach

            </div>

            {{-- Add --}}
            @if ($mode === 'block')
                <div class="mt-4">
                    <flux:button
                        type="button"
                        size="sm"
                        icon="plus"
                        wire:click="addRepeatableBlockFieldValue('{{ $field->key }}')"
                    >
                        Add {{ $field->label }}
                    </flux:button>
                </div>
            @endif

        </div>

    @endforeach

</div>
