<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestedFilm extends Model
{
    protected $fillable = [
        'filmd_id',
        'managed_id',
    ];

    protected $guarded = [
        'approval'
    ];

    public function Film()
    {
        return $this->belongsTo(Film::class);
    }

    public function User()
    {
        return $this->belongsTo(User::class);
    }
}
