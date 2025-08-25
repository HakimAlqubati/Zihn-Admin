<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Testimonial extends Model
{
    use HasTranslations;

    protected $fillable = [
        'author_name', 'author_title', 'rating', 'content',
        'avatar', 'is_visible', 'sort_order',
    ];

    public array $translatable = ['author_name', 'author_title', 'content'];

    protected $casts = [
        'is_visible' => 'boolean',
        'rating'     => 'integer',
    ];

    public function scopeVisible($q)
    {
        return $q->where('is_visible', true)->orderBy('sort_order');
    }
}
