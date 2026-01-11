<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnedFilm extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'App\Models\Film',
        'App\Models\Theater',
        'expiration_date',
    ];

    public function Film()
    {
        return $this->belongsTo(Film::class);
    }
}

