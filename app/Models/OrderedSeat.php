<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderedSeat extends Model
{
    protected $fillable = [
        'order_id',
        'seat_id',
    ];

    public function Order()
    {
        return $this->belongsTo(Order::class);
    }

    public function Seat()
    {
        return $this->belongsTo(Seat::class);
    }
}
