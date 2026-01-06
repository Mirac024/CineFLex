<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hall extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'theater_id',
        'name',
    ];

    public function Theater()
    {
        return $this->belongsTo(Theater::class);
    }

    public function Seats()
    {
        return $this->hasMany(Seat::class);
    }
}
