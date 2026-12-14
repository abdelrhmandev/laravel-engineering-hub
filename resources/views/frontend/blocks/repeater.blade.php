@foreach ($block->fieldValues->groupBy('row')->sortKeys() as $row => $rowValues)
    @php
        $values = [];

        foreach ($block->fields->sortBy([['order', 'asc'], ['id', 'asc']]) as $field) {
            $value = $rowValues->firstWhere('block_field_id', $field->id)?->value;

            $values[$field->key] = is_array($value) ? $value[app()->getLocale()] ?? '' : $value;
        }
    @endphp

    @if (($block->settings['view'] ?? null) === 'our-team repeater')
        <div class="about-content__values-list">
            <div class="about-content__value-row">
                <span class="about-content__value-num">{{ str_pad($row + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <div>
                    <strong>{{ $values['title'] ?? '' }}</strong> — {{ $values['content'] ?? '' }}.
                </div>
            </div>
        </div>
    @else
        @foreach ($block->fields->sortBy([['order', 'asc'], ['id', 'asc']]) as $field)
            @php
                $value = $rowValues->firstWhere('block_field_id', $field->id)?->value;

                $value = is_array($value) ? $value[app()->getLocale()] ?? '' : $value;
            @endphp

            @if ($field->type === 'text')
                {!! $value !!}
            @elseif ($field->type === 'custom-html')
                {!! $value !!}
            @endif
        @endforeach
    @endif
@endforeach
