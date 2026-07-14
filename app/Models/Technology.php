<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Technology extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'logo',
        'description',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($technology) {
            if (empty($technology->order)) {
                $technology->order = static::max('order') + 1;
            }
        });
    }

    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('uploads/' . $this->logo) : null;
    }
}
