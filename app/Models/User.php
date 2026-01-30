<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use http\Env;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Support\Facades\DB;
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

    public function RemainingPoints($user_id): int
    {

        $boughtSeats = DB::table("orders")
            ->where("user_id", $user_id)
            ->where("confirmed_order", true)
            ->join("ordered_seats", "orders.id", "=", "ordered_seats.order_id")
            ->count();

        // count is fetching the rows count from the query.

        $earnedPoints = $boughtSeats * config('POINTS_MULTIPLIER');
        // multiply the points by the amount of bought seats and multiplier amount.

        $pointsSpent = DB::table('redeemed_items')
            ->where('user_id', '=', $user_id)
            ->join('shops', 'shops.id', '=', 'redeemed_items.shop_id')
            ->sum('shops.cost');

        // table redeemed_items, first where condition for the user, then joining shops. sum column integer value from the shops

        return $availablePoints = $earnedPoints - $pointsSpent;

        /*$redeemedItems = DB::table('redeemed_items')
            ->where('úser_id', '=', $user_id)
            ->get();

        foreach($redeemedItems as $item)
        {
            $shop_id = $item['shop_id'];

            $boughtItem = DB::table('shops')
                ->where('id', '=', $shop_id)
                ->sum('cost');

            $pointsSpent += $boughtItem;
        }

        $pointsAvailable = $earnedPoints - $pointsSpent;*/

        /*$fetchSeats = DB::table('users')
            ->join('orders', 'users.id', '=', 'orders.user_id')
            ->where('confirmed_order', true)
            ->join('ordered_seats', 'orders.id', '=', 'ordered_seats.order_id')
            ->get();

        $seatCount = count($fetchSeats);

        $earnedPoints = $seatCount * env('points_multiplier');

        $redeemedItems = DB::table('users')
            ->join('redeemed_items', 'users.id', '=', 'redeemed_items.user_id')
            ->get();*/
    }
}
