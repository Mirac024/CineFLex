<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    protected $fillable = [
        'name',
        'cost',
        'display_image'
    ];

    public function RedeemedItems()
    {
        return $this->hasMany(RedeemedItem::class);
    }

}
