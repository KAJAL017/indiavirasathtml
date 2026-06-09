<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    /**
     * Get all settings grouped by their group name.
     * Caches the result indefinitely.
     */
    public function getAllSettings(): object
    {
        $settings = Cache::rememberForever('global_settings', function () {
            $settings = Setting::all();
            $grouped = [];

            foreach ($settings as $setting) {
                if (!isset($grouped[$setting->group])) {
                    $grouped[$setting->group] = [];
                }
                $grouped[$setting->group][$setting->key] = $setting->value;
            }

            return $grouped;
        });

        // Ensure we return an object even if cache was stored as array
        return (object) $settings;
    }

    /**
     * Clear the settings cache.
     */
    public function clearCache(): void
    {
        Cache::forget('global_settings');
    }
}
