<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AdminProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'avatar',
        'birth_date',
        'gender',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'github',
        'bio',
        'timezone',
        'language',
        'notifications_settings',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'notifications_settings' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get or create profile for user
     */
    public static function getOrCreate($userId)
    {
        return self::firstOrCreate(['user_id' => $userId]);
    }
}
