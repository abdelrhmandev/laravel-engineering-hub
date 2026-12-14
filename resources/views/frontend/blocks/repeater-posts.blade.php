<div class="about-struct-cards">
    @foreach ($block->fieldValues->groupBy('row')->sortKeys() as $row => $rowValues)
        @php
            $values = [];

            foreach ($block->fields->sortBy([['order', 'asc'], ['id', 'asc']]) as $field) {
                $value = $rowValues->firstWhere('block_field_id', $field->id)?->value;

                $values[$field->key] = is_array($value) ? $value[app()->getLocale()] ?? '' : $value;
            }
        @endphp
        <div class="about-struct-card">
            <div class="about-struct-card__num">{{ str_pad($row + 1, 2, '0', STR_PAD_LEFT) }}</div>
            <h3 class="about-struct-card__name">{!! $values['title'] ?? '' !!}</h3>
            <div class="about-struct-card__location">{!! $values['location'] ?? '' !!}</div>
            <p class="about-struct-card__desc">
                {!! $values['content'] ?? '' !!}
            </p>
            <div class="about-struct-card__services">
                {!! $values['categories'] ?? '' !!}
            </div>
        </div>
    @endforeach




</div>
