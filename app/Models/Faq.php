<?php

namespace App\Models;

use App\Contracts\Module;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Faq extends Model implements Module
{
    protected $table = 'faqs';

    protected $guarded = ['id'];

    protected $fillable = ['page_id', 'faq_category_id'];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'page_id', 'id');
    }

    public function faqCategory(): BelongsTo
    {
        return $this->belongsTo(FaqCategory::class, 'faq_category_id');
    }

    public function translate(): HasOne
    {
        return $this->hasOne(FaqTranslation::class)->where('locale', app()->getLocale());
    }

    public function translations(): HasMany
    {
        return $this->hasMany(FaqTranslation::class);
    }
}
