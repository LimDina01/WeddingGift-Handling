<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gift extends Model
{
    protected $fillable = [
        'guest_name',
        'usd_amount',
        'khr_amount',
        'source',
        'other',
    ];

    public function photos()
    {
        return $this->hasMany(GiftPhoto::class);
    }
}
