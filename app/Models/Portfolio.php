<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'client',
        'completion_date',
        'short_description',
        'description',
        'image',
        'gallery',
        'technologies_used',
        'project_url',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'completion_date' => 'date',
        'gallery' => 'array',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($portfolio) {
            if (empty($portfolio->slug)) {
                $portfolio->slug = Str::slug($portfolio->title);
            }
            if (empty($portfolio->order)) {
                $portfolio->order = static::max('order') + 1;
            }
        });

        static::updating(function ($portfolio) {
            if ($portfolio->isDirty('title')) {
                $portfolio->slug = Str::slug($portfolio->title);
            }
        });
    }

    public function getImageUrlAttribute()
    {
        return asset('uploads/' . $this->image);
    }

    public function getGalleryUrlsAttribute()
    {
        if (!$this->gallery) {
            return [];
        }
        return array_map(fn($img) => asset('uploads/' . $img), $this->gallery);
    }
}
