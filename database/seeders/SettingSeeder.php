<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::firstOrCreate([], [
            'app_name' => 'My Laravel PWA',
            'short_name' => 'LaravelPWA',
            'start_url' => '/',
            'display' => 'standalone',
            'background_color' => '#ffffff',
            'theme_color' => '#0d6efd',
            'orientation' => 'portrait',
            'status_bar' => 'black',
            'pwa_version' => '1',
            ]);
    }
}
