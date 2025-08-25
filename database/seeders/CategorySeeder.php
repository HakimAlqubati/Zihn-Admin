<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
     public function run(): void
    {
        // لا تستخدم truncate هنا
        Category::query()->delete();

        $cats = [
            ['ar' => 'تقنية', 'en' => 'Technology'],
            ['ar' => 'صحة',   'en' => 'Health'],
            ['ar' => 'تعليم', 'en' => 'Education'],
        ];

        foreach ($cats as $c) {
            Category::create([
                'name' => $c,                       // JSON translatable
                'slug' => strtolower($c['en']),     // slug واحد
            ]);
        }
    }
}
