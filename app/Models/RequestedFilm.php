<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Film;
use App\Models\User;
use App\Models\Theater;

class RequestedFilm extends Model
{
    protected $fillable = [
        'film_id',
        'user_id',
        'cinema_id',
        'approval'
    ];

    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function theater()
    {
        return $this->belongsTo(Theater::class, 'cinema_id', 'id');

    }

}

