<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageTranslation extends Model
{
    protected $table = 'page_translations';

    public $timestamps = true;

    protected $fillable = [
        'page_id',
        'title',
        'description',
        'slug',
        'sub_title',
        'locale',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }
}
