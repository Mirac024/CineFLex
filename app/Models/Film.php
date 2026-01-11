<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    const CREATED_AT = null;
    const UPDATED_AT = null;
    protected $fillable = [
        'title',
        'bio',
        'genre_id',
        'age_rating',
        'duration',
        'front_cover',
    ];

    public function RequestedFIlm()
    {
        return $this->hasMany(RequestedFilm::class);
    }

    public function Genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function FilmCategories()
    {
        return $this->hasMany(FilmCategory::class);
    }
}
