<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('settings')) {
    function settings(string $key, $default = null)
    {
        $settings = app('settings');

        if (! is_array($settings)) {
            return $default;
        }

        return $settings[$key] ?? $default;
    }
}

if (! function_exists('get_setting_asset')) {
    function get_setting_asset(string $key, $fallback = null): string
    {
        $path = settings($key);

        // External URL
        if (! empty($path)) {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            // Static theme asset
            if (str_starts_with($path, 'assets/')) {
                return asset($path);
            }

            // Uploaded public file
            if (Storage::disk('public')->exists($path)) {
                return Storage::disk('public')->url($path);
            }
        }

        // Config fallback
        if ($fallback !== null) {
            return asset(config($fallback, $fallback));
        }

        // Default application logo
        return asset(config('project.app.logo'));
    }
}
