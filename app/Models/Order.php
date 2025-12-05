<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'performance_Id',
        'user_id',
    ];

    protected $guarded = [
        'confirmation_order',
    ];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function OrderedSeats()
    {
        return $this->hasMany(OrderedSeat::class);
    }
}
