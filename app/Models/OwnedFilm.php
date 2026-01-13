<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnedFilm extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'film_id',
        'theater_id',
        'expiration_date',
    ];

    public function Film()
    {
        return $this->belongsTo(Film::class);
    }
}

