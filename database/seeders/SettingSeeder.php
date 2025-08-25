<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::truncate();

        Setting::setValue('site.whatsapp', '+967773030069');
        Setting::setValue('site.title', ['ar' => 'موقع ذهن', 'en' => 'Zihn Website']);
        Setting::setValue('site.subtitle', ['ar' => 'لوحة تحكم حديثة', 'en' => 'Modern Control Panel']);
    }
}
