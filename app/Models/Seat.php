<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    protected $fillable = [
        'seat_row',
        'seat_number',
        'hall_id',
    ];

    public function OrderedSeats()
    {
        return $this->hasMany(OrderedSeat::class);
    }

    public $timestamps = false;
}
