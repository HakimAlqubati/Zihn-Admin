<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class HeroSlide extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title', 'desc', 'button_label',
        'icon_name', 'gradient_key',
        'sort_order', 'is_active',
        'link_url', 'link_target',
        'starts_at', 'ends_at',
    ];

    public array $translatable = ['title', 'desc', 'button_label'];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
    ];

    /** فعّال الآن (ضمن النطاق الزمني إن وُجد) */
    public function scopeActive($q)
    {
        $now = now();
        return $q->where('is_active', true)
                 ->where(function ($q) use ($now) {
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                 })
                 ->where(function ($q) use ($now) {
                    $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
                 })
                 ->orderBy('sort_order');
    }
}
