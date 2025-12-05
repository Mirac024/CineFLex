<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FilmCategory extends Model
{
    protected $fillable = [
        'film_id',
        'category_id',
    ];

    public function Film()
    {
        return $this->belongsTo(Film::class);
    }

    public function Category()
    {
        return $this->belongsTo(Category::class);
    }
}
