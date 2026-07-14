<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContactSetting;

class DynamicContactSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Email addresses
        ContactSetting::create([
            'type' => 'email',
            'value' => 'info@comprof.com',
            'label' => 'General Inquiry',
            'display_order' => 1,
            'is_active' => true,
        ]);

        ContactSetting::create([
            'type' => 'email',
            'value' => 'support@comprof.com',
            'label' => 'Support',
            'display_order' => 2,
            'is_active' => true,
        ]);

        // Phone numbers
        ContactSetting::create([
            'type' => 'phone',
            'value' => '+62 21 1234 5678',
            'label' => 'Main Office',
            'display_order' => 1,
            'is_active' => true,
        ]);

        ContactSetting::create([
            'type' => 'phone',
            'value' => '+62 812 3456 7890',
            'label' => 'WhatsApp',
            'display_order' => 2,
            'is_active' => true,
        ]);

        // Addresses
        ContactSetting::create([
            'type' => 'address',
            'value' => 'Jl. Sudirman No. 123, Jakarta Pusat, DKI Jakarta 10220, Indonesia',
            'label' => 'Head Office',
            'display_order' => 1,
            'is_active' => true,
        ]);

        // Social media links
        ContactSetting::create([
            'type' => 'social',
            'value' => 'https://twitter.com/comprof',
            'label' => 'Twitter',
            'display_order' => 1,
            'is_active' => true,
        ]);

        ContactSetting::create([
            'type' => 'social',
            'value' => 'https://facebook.com/comprof',
            'label' => 'Facebook',
            'display_order' => 2,
            'is_active' => true,
        ]);

        ContactSetting::create([
            'type' => 'social',
            'value' => 'https://linkedin.com/company/comprof',
            'label' => 'LinkedIn',
            'display_order' => 3,
            'is_active' => true,
        ]);

        ContactSetting::create([
            'type' => 'social',
            'value' => 'https://github.com/comprof',
            'label' => 'GitHub',
            'display_order' => 4,
            'is_active' => true,
        ]);

        ContactSetting::create([
            'type' => 'social',
            'value' => 'https://instagram.com/comprof',
            'label' => 'Instagram',
            'display_order' => 5,
            'is_active' => true,
        ]);
    }
}
