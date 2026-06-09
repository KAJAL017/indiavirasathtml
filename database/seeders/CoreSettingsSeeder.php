<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class CoreSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General
            ['group' => 'general', 'key' => 'site_name', 'value' => 'Indian Virasat', 'type' => 'text', 'label' => 'Site Name'],
            ['group' => 'general', 'key' => 'logo', 'value' => '', 'type' => 'image', 'label' => 'Logo'],
            ['group' => 'general', 'key' => 'favicon', 'value' => '', 'type' => 'image', 'label' => 'Favicon'],
            ['group' => 'general', 'key' => 'support_email', 'value' => 'care@indianvirasat.com', 'type' => 'text', 'label' => 'Support Email'],
            ['group' => 'general', 'key' => 'support_phone', 'value' => '+91-1234567890', 'type' => 'text', 'label' => 'Support Phone'],
            ['group' => 'general', 'key' => 'announcement_text', 'value' => '|| 80% Off For Your First Orders, Use Code "FIRST80" || Get ₹100 Off+ On All The Prepaid Orders || COD Available || Free Shipping In INDIA ||', 'type' => 'textarea', 'label' => 'Announcement Text'],
            ['group' => 'general', 'key' => 'announcement_enabled', 'value' => '1', 'type' => 'boolean', 'label' => 'Enable Announcement Bar'],

            // Social
            ['group' => 'social', 'key' => 'facebook', 'value' => 'https://www.facebook.com/indianvirasat/', 'type' => 'text', 'label' => 'Facebook URL'],
            ['group' => 'social', 'key' => 'instagram', 'value' => 'https://www.instagram.com/indianvirasat/', 'type' => 'text', 'label' => 'Instagram URL'],
            ['group' => 'social', 'key' => 'x', 'value' => 'https://x.com/indianvirasat', 'type' => 'text', 'label' => 'X (Twitter) URL'],
            ['group' => 'social', 'key' => 'pinterest', 'value' => 'https://in.pinterest.com/indianvirasat1/', 'type' => 'text', 'label' => 'Pinterest URL'],
            ['group' => 'social', 'key' => 'youtube', 'value' => 'https://www.youtube.com/channel/UCgDsFvXqaD6GMIj4EZmgmXw', 'type' => 'text', 'label' => 'YouTube URL'],

            // SEO
            ['group' => 'seo', 'key' => 'meta_title', 'value' => 'Indian Virasat - Ethnic Fashion Store', 'type' => 'text', 'label' => 'Default Meta Title'],
            ['group' => 'seo', 'key' => 'meta_description', 'value' => 'Discover the finest ethnic fashion at Indian Virasat. Shop suit sets, dresses, and more.', 'type' => 'textarea', 'label' => 'Default Meta Description'],

            // Footer
            ['group' => 'footer', 'key' => 'footer_text', 'value' => "Blending tradition with modern trends, Indian Virasat celebrates the essence of today's woman through timeless ethnic, fusion and western styles crafted with elegance and detail.", 'type' => 'textarea', 'label' => 'Footer Description'],
            ['group' => 'footer', 'key' => 'copyright_text', 'value' => 'All Rights Reserved.', 'type' => 'text', 'label' => 'Copyright Text'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
