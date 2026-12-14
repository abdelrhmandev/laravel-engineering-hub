<?php

namespace App\Models;

use App\Contracts\Module;
use Illuminate\Database\Eloquent\Model;

class Client extends Model implements Module
{
    protected $guarded = ['id'];

    protected $table = 'clients';

    protected $fillable = ['id', 'title', 'slug', 'image', 'page_id', 'client_category_id'];

    public function category()
    {
        return $this->belongsTo(ClientCategory::class, 'client_category_id');
    }

    public function page()
    {
        return $this->belongsTo(Page::class, 'page_id', 'id');
    }
}
