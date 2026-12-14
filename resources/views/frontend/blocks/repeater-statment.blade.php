<div class="about-values">

    <h3 class="about-values__label">
        {{ $block->title[app()->getLocale()] }}
    </h3>

    <div class="about-values__grid">

        @foreach ($block->fieldValues->groupBy('row')->sortKeys() as $row => $rowValues)
            @php
                $values = [];

                foreach ($block->fields->sortBy([['order', 'asc'], ['id', 'asc']]) as $field) {
                    $value = $rowValues->firstWhere('block_field_id', $field->id)?->value;

                    $values[$field->key] = is_array($value) ? $value[app()->getLocale()] ?? '' : $value;
                }
            @endphp

            <div class="about-value-card">

                <div class="about-value-card__num">
                    {{ str_pad($row + 1, 2, '0', STR_PAD_LEFT) }}
                </div>

                <div class="about-value-card__name">
                    {!! $values['title'] ?? '' !!}
                </div>

                <div class="about-value-card__desc">
                    {!! $values['content'] ?? '' !!}
                </div>

            </div>
        @endforeach

    </div>

</div>

