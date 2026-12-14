<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientCategoryTranslation extends Model
{
    protected $table = 'client_category_translations';

    protected $fillable = [
        'client_category_id',
        'title',
        'slug',
        'locale',
    ];
}
