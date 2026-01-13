<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Symfony\Polyfill\Uuid\Uuid;

class User extends Authenticatable
{


    public $incrementing = false;
    protected $keyType = 'string';

/** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    use HasUlids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'phone_number',
        'email',
        'password',
        'role',
        'theater_id',
    ];
    public function getNameAttribute()
    {
        $parts = array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name
        ]);

        return implode(' ', $parts);
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function StaffChanges()
    {
        return $this->hasMany(StaffChange::class);
    }

    public function Orders()
    {
        return $this->hasMany(Order::class);
    }

    public function RedeemedItems()
    {
        return $this->hasMany(RedeemedItem::class);
    }

    public function AuditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function RequestedFilm()
    {
        return $this->hasMany(RequestedFilm::class);
    }

    public function theater()
    {
        return $this->belongsTo(Theater::class);
    }

    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

}
