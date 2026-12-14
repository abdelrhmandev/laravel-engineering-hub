<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FaqCategory extends Model
{
    protected $guarded = ['id'];

    public function translate(): HasOne
    {
        return $this->hasOne(FaqCategoryTranslation::class)
            ->where('locale', app()->getLocale());
    }

    public function translations(): HasMany
    {
        return $this->hasMany(FaqCategoryTranslation::class);
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }
}
