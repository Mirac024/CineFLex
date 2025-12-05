<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Performance extends Model
{
    protected $fillable = [
        'film_id',
        'start_time',
        'end_time',
        'hall_id',
    ];

    public function Film()
    {
        return $this->belongsTo(Film::class);
    }

    public function Hall()
    {
        return $this->belongsTo(Hall::class);
    }

    public function Orders()
    {
        return $this->hasMany(Order::class);
    }
}
