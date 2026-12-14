<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $guarded = ['id'];

    protected $table = 'testimonials';

    protected $fillable = ['id', 'order'];

    public function translate()
    {
        return $this->hasOne(TestimonialTranslation::class)->where('locale', app()->getLocale());
    }

    public function translations()
    {
        return $this->hasMany(TestimonialTranslation::class);
    }
}
