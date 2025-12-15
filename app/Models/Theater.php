<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theater extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'name',
        'city_id',
        'street_name',
        'house_numbeer',
        'zip_code',
    ];

    public function Halls()
    {
        return $this->hasMany(Hall::class);
    }

    public function city()
    {
        return $this->hasMany(City::class);
    }
}
