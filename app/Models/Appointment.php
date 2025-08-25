<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'specialist_id', 'user_id', 'name', 'phone', 'email',
        'scheduled_at', 'status', 'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function specialist()
    {
        return $this->belongsTo(Specialist::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUpcoming($q)
    {
        return $q->where('scheduled_at', '>=', now())->orderBy('scheduled_at');
    }
}
