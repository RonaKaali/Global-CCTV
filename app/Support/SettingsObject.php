<?php

namespace App\Support;

/**
 * Helper class to access settings as properties
 * with automatic key alias mapping for backward compatibility
 */
class SettingsObject implements \ArrayAccess
{
    protected $settings;

    /**
     * Key aliases: view calls short key -> maps to database key
     * This bridges the gap between database keys (with prefixes) and view keys (without)
     */
    protected static $keyAliases = [
        // Colors
        'primary_color' => 'brand_primary_color',
        'primary_color_hover' => 'brand_primary_color',
        'accent_color' => 'brand_accent_color',
        'accent_color_hover' => 'brand_accent_color',
        'dark_color' => 'brand_dark_color',
        
        // SEO
        'meta_title' => 'site_name',
        'meta_description' => 'seo_meta_description',
        'meta_keywords' => 'seo_keywords',
        'meta_author' => 'seo_author',
        
        // Contact info (short -> full name)
        'email' => 'contact_email',
        'phone' => 'contact_phone',
        'address' => 'contact_address',
        'whatsapp' => 'contact_whatsapp',
        
        // Social media
        'twitter' => 'social_twitter',
        'facebook' => 'social_facebook',
        'linkedin' => 'social_linkedin',
        'instagram' => 'social_instagram',
        'github' => 'social_github',
        
        // Logo & branding
        'favicon' => 'logo_favicon',
        'og_image' => 'logo_og_image',
        'twitter_card' => 'seo_twitter_card',
        'site_name' => 'site_name',
    ];

    public function __construct($settings = [])
    {
        $this->settings = $settings;
    }

    public function __get($key)
    {
        // 1. Try direct key first
        if (array_key_exists($key, $this->settings)) {
            return $this->settings[$key];
        }
        
        // 2. Try alias mapping
        $alias = self::$keyAliases[$key] ?? null;
        if ($alias && array_key_exists($alias, $this->settings)) {
            return $this->settings[$alias];
        }
        
        return null;
    }

    public function __isset($key)
    {
        if (isset($this->settings[$key])) {
            return true;
        }
        
        $alias = self::$keyAliases[$key] ?? null;
        if ($alias && isset($this->settings[$alias])) {
            return true;
        }
        
        return false;
    }

    public function all()
    {
        return $this->settings;
    }

    // ArrayAccess implementation
    public function offsetExists($offset)
    {
        return $this->__isset($offset);
    }

    public function offsetGet($offset)
    {
        return $this->__get($offset);
    }

    public function offsetSet($offset, $value)
    {
        $this->settings[$offset] = $value;
    }

    public function offsetUnset($offset)
    {
        unset($this->settings[$offset]);
    }
}

