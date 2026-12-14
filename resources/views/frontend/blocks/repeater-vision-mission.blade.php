<div class="about-vm-grid">

    @foreach ($block->fieldValues->groupBy('row')->sortKeys() as $row => $rowValues)

        @php
            $values = [];

            foreach ($block->fields->sortBy([['order', 'asc'], ['id', 'asc']]) as $field) {
                $value = $rowValues->firstWhere('block_field_id', $field->id)?->value;

                $values[$field->key] = is_array($value)
                    ? ($value[app()->getLocale()] ?? '')
                    : $value;
            }
        @endphp

        <div class="about-vm-card">

            <div class="about-vm-card__label">
                {!! $values['title'] ?? '' !!}
            </div>

            <p class="about-vm-card__text">
                {!! $values['content'] ?? '' !!}
            </p>

        </div>

    @endforeach

</div>
