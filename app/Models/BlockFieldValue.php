<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockFieldValue extends Model
{
    protected $fillable = [
        'block_id',
        'block_field_id',
        'row',
        'index',
        'value',
    ];

    protected $casts = [
        'value' => 'array',
        'row' => 'integer',
        'index' => 'integer',
    ];

    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    public function blockField(): BelongsTo
    {
        return $this->belongsTo(BlockField::class);
    }

    public function translate(?string $locale = null): mixed
    {
        $locale ??= app()->getLocale();

        if (! is_array($this->value)) {
            return $this->value;
        }

        return $this->value[$locale]
            ?? $this->value[config('app.fallback_locale')]
            ?? reset($this->value)
            ?? null;
    }
}
