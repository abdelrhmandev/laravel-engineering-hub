<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientCategory extends Model
{
    protected $guarded = ['id'];

    protected $table = 'client_categories';

    protected $fillable = ['id'];

    public function translate()
    {
        return $this->hasOne(ClientCategoryTranslation::class)->where('locale', app()->getLocale());
    }

    public function translations()
    {
        return $this->hasMany(ClientCategoryTranslation::class);
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }
}
