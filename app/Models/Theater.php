<?php

namespace App\Models;
use App\Models\City;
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

    public function admins()
    {
        return $this->hasMany(User::class);
    }

    public function Halls()
    {
        return $this->hasMany(Hall::class);
    }

//    public function city()
//    {
//        return $this->hasMany(City::class);
//    }
    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
