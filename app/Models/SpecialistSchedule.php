<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialistSchedule extends Model
{
    protected $fillable = [
        'specialist_id', 'weekday', 'start_time', 'end_time', 'slot_minutes', 'is_active',
    ];

    protected $casts = [
        'weekday'      => 'integer',
        'slot_minutes' => 'integer',
        'is_active'    => 'boolean',
    ];

    public function specialist()
    {
        return $this->belongsTo(Specialist::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }
}
