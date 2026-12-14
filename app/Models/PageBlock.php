<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

class PageBlock extends Pivot
{
    protected $table = 'page_block';

    public $incrementing = true;

    protected $fillable = [
        'page_id',
        'block_id',
        'order',
        'is_visible',
        'anchor',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    /**
     * Keep the old fieldValues() API.
     *
     * BlockFieldValue belongs to Block, not PageBlock.
     */
    public function fieldValues(): HasMany
    {
        return $this->block->fieldValues();
    }

    /*
    |--------------------------------------------------------------------------
    | Field Value Helpers
    |--------------------------------------------------------------------------
    */

    public function getValueFor(
        BlockField $field,
        int $row = 0,
        int $index = 0
    ): mixed {
        return $this->fieldValues
            ->where('block_field_id', $field->id)
            ->where('row', $row)
            ->where('index', $index)
            ->first()?->value;
    }

    public function getValueForKey(
        string $key,
        int $row = 0,
        int $index = 0
    ): mixed {
        $field = $this->block?->getFieldByKey($key);

        if (! $field) {
            return null;
        }

        return $this->getValueFor($field, $row, $index);
    }

    public function getGroupedValues(): array
    {
        return $this->fieldValues
            ->groupBy('row')
            ->map(function ($rowValues) {
                return $rowValues
                    ->groupBy('index')
                    ->map(function ($indexValues) {
                        return $indexValues
                            ->mapWithKeys(function ($fieldValue) {
                                return [
                                    $fieldValue->blockField->key => $fieldValue->value,
                                ];
                            });
                    });
            })
            ->toArray();
    }

    /*
    |--------------------------------------------------------------------------
    | Visibility
    |--------------------------------------------------------------------------
    */

    public function isVisible(): bool
    {
        return $this->is_visible
            && $this->block?->is_active;
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function resolveRelationField(BlockField $field)
    {
        if ($field->type !== 'relation') {
            return collect();
        }

        $settings = $field->settings ?? [];
        $relation = $settings['relation'] ?? [];
        $module = $relation['module'] ?? null;

        if (! $module) {
            return collect();
        }

        $models = [
            'faq' => Faq::class,
            'client' => Client::class,
            'page' => Page::class,
            'clientcategories' => ClientCategory::class,
            'testimonials' => Testimonial::class,
        ];

        $with = [
            'faq' => [
                'translate:faq_id,question,answer',
            ],

            'testimonials' => [
                'translate:testimonial_id,title,position,company,content',
            ],

            'client' => [],

            'clientcategories' => [
                'translate:client_category_id,title',
            ],

            'page' => [
                'translate:page_id,title,description,slug',
            ],
        ];

        $where = [
            'faq' => [],

            'client' => [],

            'clientcategories' => [],

            'testimonials' => [],

            'page' => [
                'show_in_home' => 1,
            ],
        ];

        $model = $models[$module] ?? null;

        if (! $model) {
            return collect();
        }

        $query = $model::query();

        /*
        |--------------------------------------------------------------------------
        | Eager Loading
        |--------------------------------------------------------------------------
        */

        if (! empty($with[$module])) {
            $query->with($with[$module]);
        }

        /*
        |--------------------------------------------------------------------------
        | Where Conditions
        |--------------------------------------------------------------------------
        */

        if (! empty($where[$module])) {
            foreach ($where[$module] as $key => $value) {
                if (str_starts_with($key, 'has.')) {
                    $relationConstraint = substr($key, 4);

                    [$relationName, $column] = explode(
                        ':',
                        $relationConstraint,
                        2
                    );

                    $query->whereHas(
                        $relationName,
                        function ($q) use ($column, $value) {
                            if (is_array($value) && count($value) === 2) {
                                $q->where(
                                    $column,
                                    $value[0],
                                    $value[1]
                                );
                            } else {
                                $q->where($column, $value);
                            }
                        }
                    );

                    continue;
                }

                $query->where($key, $value);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Ordering
        |--------------------------------------------------------------------------
        */

        if ($module === 'testimonials') {
            $query->orderBy(
                Testimonial::query()
                    ->select('title')
                    ->from('testimonial_translations')
                    ->whereColumn(
                        'testimonial_translations.testimonial_id',
                        'testimonials.id'
                    )
                    ->limit(1),
                'asc'
            );
        } else {
            $orderBy = $relation['order_by'] ?? 'created_at';
            $direction = $relation['order_direction'] ?? 'desc';

            if (
                in_array($direction, ['asc', 'desc'], true)
                && preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $orderBy)
            ) {
                $query->orderBy($orderBy, $direction);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Limit
        |--------------------------------------------------------------------------
        */

        $limit = (int) ($relation['limit'] ?? 0);

        if ($limit > 0) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Rows
    |--------------------------------------------------------------------------
    */

    public function getRowCount(): int
    {
        return $this->fieldValues->max('row') ?? 0;
    }
}
