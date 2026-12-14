<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Newsletter extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'subscribed_at', 'unsubscribed_at'];

    protected $hidden = ['unsubscribe_token_hash'];

    protected function casts(): array
    {
        return [
            'subscribed_at' => 'immutable_datetime',
            'unsubscribed_at' => 'immutable_datetime',
            'confirmation_queued_at' => 'immutable_datetime',
        ];
    }

    public function scopeSubscribed(Builder $query): Builder
    {
        return $query->whereNull('unsubscribed_at');
    }
}
