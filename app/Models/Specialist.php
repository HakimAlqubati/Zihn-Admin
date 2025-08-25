<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Specialist extends Model
{
    use HasTranslations;

    protected $fillable = [
        'name', 'specialty', 'bio', 'photo',
        'phone', 'whatsapp', 'is_active', 'sort_order',
    ];

    public array $translatable = ['name', 'specialty', 'bio'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function schedules()
    {
        return $this->hasMany(SpecialistSchedule::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
