<div class="w-full space-y-6">

    {{-- ================================================= --}}
    {{-- REPEATABLE BLOCK ITEMS --}}
    {{-- ================================================= --}}
    @php
        use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

        $locales = LaravelLocalization::getSupportedLocales();
    @endphp
    @foreach ($repeatableRows as $row)
        <div wire:key="repeatable-row-{{ $row }}"
            class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">

            {{-- ================================================= --}}
            {{-- ITEM HEADER --}}
            {{-- ================================================= --}}

            <div class="mb-5 flex items-center justify-between">

                <h3 class="text-base font-semibold text-zinc-900 dark:text-white">
                    {{ __('Item') }} {{ $loop->iteration }}
                </h3>

                @if (count($repeatableRows) > 1)
                    <flux:button type="button" size="sm" variant="danger" icon="trash"
                        wire:click="removeRepeatableRow({{ $row }})">
                        {{ __('Remove') }}
                    </flux:button>
                @endif

            </div>


            {{-- ================================================= --}}
            {{-- FIELDS --}}
            {{-- ================================================= --}}

            <div class="space-y-5">

                @foreach ($fields as $field)
                    @php
                        $fieldKey = $field->key;
                        $value = $repeatableValues[$row][$fieldKey] ?? null;
                    @endphp


                    <div wire:key="repeatable-{{ $row }}-field-{{ $field->id }}">

                        @switch($field->type)
                            {{-- ================================================= --}}
                            {{-- TEXT --}}
                            {{-- ================================================= --}}
                            @case('text')
                                @if ($field->translatable)
                                    @foreach ($locales as $localeCode => $properties)
                                        <flux:field>

                                            <flux:label>
                                                {{ $field->label }}

                                                <span class="text-xs text-zinc-400">
                                                    ({{ strtoupper($localeCode) }})
                                                </span>

                                                @if ($field->required)
                                                    <span class="text-red-500">*</span>
                                                @endif
                                            </flux:label>

                                            <flux:input type="text"
                                                wire:model="repeatableValues.{{ $row }}.{{ $fieldKey }}.{{ $localeCode }}"
                                                placeholder="{{ $field->placeholder ?? '' }}" />

                                            @error("repeatableValues.{$row}.{$fieldKey}.{$localeCode}")
                                                <flux:error>
                                                    {{ $message }}
                                                </flux:error>
                                            @enderror

                                        </flux:field>
                                    @endforeach
                                @endif
                            @break

                            {{-- ================================================= --}}
                            {{-- TEXTAREA --}}
                            {{-- ================================================= --}}
                            @case('custom-html')
                                @if ($field->translatable)
                                    @foreach ($locales as $localeCode => $properties)
                                        <flux:field>

                                            <flux:label>
                                                {{ $field->label }}

                                                <span class="text-xs text-zinc-400">
                                                    ({{ strtoupper($localeCode) }})
                                                </span>
                                            </flux:label>

                                            <flux:textarea
                                                wire:model="repeatableValues.{{ $row }}.{{ $fieldKey }}.{{ $localeCode }}" />

                                        </flux:field>
                                    @endforeach
                                @endif
                            @break

                            {{-- ================================================= --}}
                            {{-- FALLBACK --}}
                            {{-- ================================================= --}}

                            @default
                                <flux:field>

                                    <flux:label>
                                        {{ $field->label }}
                                    </flux:label>

                                    <flux:input type="text"
                                        wire:model="repeatableValues.{{ $row }}.{{ $fieldKey }}" />

                                </flux:field>
                        @endswitch

                    </div>
                @endforeach

            </div>

        </div>
    @endforeach


    {{-- ================================================= --}}
    {{-- ADD ITEM --}}
    {{-- ================================================= --}}

    <div class="flex justify-end">

        <flux:button type="button" variant="outline" icon="plus" wire:click="addRepeatableRow">
            {{ __('Add Item') }}
        </flux:button>

    </div>

</div>
