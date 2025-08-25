<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Post extends Model
{
    use SoftDeletes, HasTranslations;

    protected $fillable = [
        'title', 'excerpt', 'content', 'slug', 'cover_image',
        'status', 'published_at', 'author_id', 'seo_title', 'seo_desc', 'meta',
    ];

    public array $translatable = [
        'title', 'excerpt', 'content', 'seo_title', 'seo_desc',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'meta'         => 'array',
    ];

    // علاقات
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'post_category');
    }

    // سكوبات مفيدة
    public function scopePublished($q)
    {
        return $q->where('status', 'published')
                 ->whereNotNull('published_at')
                 ->where('published_at', '<=', now());
    }

    // Accessor بسيط لإرجاع عنوان آمن
    public function getSafeTitleAttribute(): string
    {
        return (string) ($this->title ?? '');
    }
}
