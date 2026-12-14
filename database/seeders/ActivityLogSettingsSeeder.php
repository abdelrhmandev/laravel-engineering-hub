<?php

namespace Database\Seeders;

use App\Models\ActivityLogSetting;
use Illuminate\Database\Seeder;

class ActivityLogSettingsSeeder extends Seeder
{
    public function run(): void
    {
        ActivityLogSetting::registerDiscoveredModels();
    }
}
