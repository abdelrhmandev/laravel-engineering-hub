<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class SettingsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('settings', function () {
            return Cache::rememberForever('settings', function () {
                return Setting::query()
                    ->pluck('value', 'key')
                    ->toArray();
            });
        });

        $this->app->singleton('social_settings', function () {
            return collect(app('settings'))
                ->filter(
                    fn ($value, $key) => str_starts_with($key, 'social_')
                )
                ->toArray();
        });
    }
}
