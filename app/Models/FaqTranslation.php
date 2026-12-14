<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FaqTranslation extends Model
{
    protected $table = 'faq_translations';

    protected $fillable = [
        'question',
        'answer',
        'locale',
    ];

    public $timestamps = true;

    public function faq(): BelongsTo
    {
        return $this->belongsTo(Faq::class);
    }
}
