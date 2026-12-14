<?php

namespace App\Models;

use App\Contracts\Module;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Activity;

class Page extends Model implements Module
{
    use SoftDeletes;

    protected $fillable = ['image', 'template', 'parent_id', 'show_in_home', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
        'show_in_home' => 'boolean',
    ];

    public function blocks(): BelongsToMany
    {
        return $this->belongsToMany(Block::class, 'page_block')
            ->using(PageBlock::class)
            ->withPivot(['id', 'order', 'is_visible', 'anchor'])
            ->withTimestamps()
            ->orderByPivot('order');
    }

    public function activeBlocks(): BelongsToMany
    {
        return $this->blocks()->wherePivot('is_visible', true)->where('blocks.is_active', true);
    }

    public function pageBlocks(): HasMany
    {
        return $this->hasMany(PageBlock::class)->orderBy('order');
    }

    public function translations()
    {
        return $this->hasMany(PageTranslation::class);
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class, 'page_id');
    }

    public function translate()
    {
        return $this->hasOne(PageTranslation::class)->where('locale', app()->getLocale());
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class, 'page_id');
    }

    public function children()
    {
        return $this->hasMany(Page::class, 'parent_id');
    }

    public function childrenRecursive()
    {
        return $this->children()->with(['translate', 'childrenRecursive']);
    }

    public function parent()
    {
        return $this->belongsTo(Page::class, 'parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'subject');
    }

    public function seo(): MorphOne
    {
        return $this->morphOne(Seo::class, 'seoable');
    }
}
