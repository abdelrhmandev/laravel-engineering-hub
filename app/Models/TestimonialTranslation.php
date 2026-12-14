<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestimonialTranslation extends Model
{
    protected $table = 'testimonial_translations';

    public $timestamps = false;

    protected $fillable = [
        'testimonial_id',
        'title',
        'locale',
        'position',
        'company',
        'content',
    ];
}
