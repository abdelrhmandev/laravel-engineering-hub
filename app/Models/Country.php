<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = [
        'title_en',
        'title_ar',
        'code',
        'flag',
    ];

    public $timestamps = false;
}
