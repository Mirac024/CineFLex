<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'old_data',
        'new_data',
    ];

    protected $guarded = [
        'entity',
        'affected_id',
        'action_type',
        'executed_by',
    ];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public $timestamps = false;
}
