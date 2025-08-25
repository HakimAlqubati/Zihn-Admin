<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    { // عطّل مؤقتًا (اختياري لكنه مريح)
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');

    // رتّب التفريغ حسب الاعتماد:
    DB::table('post_category')->truncate();
    DB::table('appointments')->truncate();
    DB::table('specialist_schedules')->truncate();
    DB::table('posts')->truncate();
    DB::table('categories')->truncate();
    DB::table('testimonials')->truncate();
    DB::table('specialists')->truncate();
    DB::table('settings')->truncate();

    DB::statement('SET FOREIGN_KEY_CHECKS=1;');

    // الآن شغّل الـ seeders بدون أي truncate داخلها
    $this->call([
      // HeroSlideSeeder::class,
        CategorySeeder::class,
        // PostSeeder::class,
        // TestimonialSeeder::class,
        // SpecialistSeeder::class,
        // SpecialistScheduleSeeder::class,
        // AppointmentSeeder::class,
        // SettingSeeder::class,
    ]);
    }
}
