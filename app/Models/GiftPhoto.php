<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftPhoto extends Model
{
    protected $fillable = ['gift_id', 'path'];

    public function gift()
    {
        return $this->belongsTo(Gift::class);
    }
}


