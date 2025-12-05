<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $fillable = [
        'title',
        'bio',
        'genre_id',
        'duration',
        'front_cover',
    ];

    protected $guarded = [
        'age_rating',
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
