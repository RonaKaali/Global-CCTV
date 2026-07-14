<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContactSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'value',
        'label',
        'icon',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'display_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get active contact settings ordered by display_order
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('display_order');
    }

    /**
     * Get contact settings by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Get all active contact settings grouped by type
     */
    public static function getAllActive()
    {
        return self::active()->get()->groupBy('type');
    }

    /**
     * Get contact settings by type (e.g., all emails, all phones)
     */
    public static function getByType($type)
    {
        return self::active()->byType($type)->get();
    }

    /**
     * Get first contact setting by type
     */
    public static function getFirstByType($type, $default = null)
    {
        $contact = self::active()->byType($type)->first();
        return $contact ? $contact->value : $default;
    }
}
