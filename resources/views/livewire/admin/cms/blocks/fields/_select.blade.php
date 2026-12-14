@if (!empty($field->settings['load_parent_page']))

    @if ($is_repeatable)

        <flux:select
            wire:model="repeatableValues.{{ $row }}.{{ $field->key }}"
            id="repeatableValues-{{ $row }}-{{ $field->key }}"
        >
            <flux:select.option value="">
                Choose an option...
            </flux:select.option>

            @foreach ($pages->whereNull('parent_id') as $option)
                <flux:select.option value="{{ $option->id }}">
                    {{ $option->translate->title }}
                </flux:select.option>
            @endforeach

        </flux:select>

        <flux:error
            name="repeatableValues.{{ $row }}.{{ $field->key }}"
        />

    @else

        <flux:select
            wire:model="values.{{ $field->key }}"
            id="values-{{ $field->key }}"
        >
            <flux:select.option value="">
                Choose an option...
            </flux:select.option>

            @foreach ($pages->whereNull('parent_id') as $option)
                <flux:select.option value="{{ $option->id }}">
                    {{ $option->translate->title }}
                </flux:select.option>
            @endforeach

        </flux:select>

        <flux:error
            name="values.{{ $field->key }}"
        />

    @endif

@endif
