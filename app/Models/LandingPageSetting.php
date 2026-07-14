<?php

namespace App\Models;

use App\Support\SettingsObject;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LandingPageSetting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get setting value by key
     */
    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set setting value by key
     */
    public static function set($key, $value)
    {
        $setting = self::firstOrNew(['key' => $key]);
        $setting->value = $value;
        $setting->save();
        return $setting->value;
    }

    /**
     * Get all settings as array
     */
    public static function allSettings()
    {
        return self::all()->pluck('value', 'key')->toArray();
    }

    /**
     * Get multiple settings by keys
     */
    public static function getMany($keys, $defaults = [])
    {
        $settings = self::whereIn('key', $keys)->get()->pluck('value', 'key');
        return array_merge($defaults, $settings->toArray());
    }

    /**
     * Get settings as object for backward compatibility with views
     */
    public static function getSettings()
    {
        return new SettingsObject(self::allSettings());
    }
}
