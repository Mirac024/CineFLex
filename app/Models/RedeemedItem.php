<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RedeemedItem extends Model
{
    protected $fillable = [
        'shop_id',
        'user_Id',
    ];

    public function Shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function User()
    {
        return $this->belongsTo(User::class);
    }
}
