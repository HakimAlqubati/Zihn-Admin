<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSlide;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        HeroSlide::query()->delete();

        $slides = [
            [
                'title' => ['ar' => 'أهمية ١', 'en' => 'Importance 1'],
                'desc'  => ['ar' => 'نص موجز يشرح الفائدة الأولى.', 'en' => 'Short copy about the first value.'],
                'button_label' => ['ar' => 'احجز الآن', 'en' => 'Book Now'],
                'icon_name'    => 'lightbulb',
                'gradient_key' => 'yellow_pink_purple',
                'sort_order'   => 1,
                'is_active'    => true,
            ],
            [
                'title' => ['ar' => 'أهمية ٢', 'en' => 'Importance 2'],
                'desc'  => ['ar' => 'ميزة ثانية تعزز الثقة.', 'en' => 'Second benefit that builds trust.'],
                'button_label' => ['ar' => 'اكتشف أكثر', 'en' => 'Learn More'],
                'icon_name'    => 'heart',
                'gradient_key' => 'pink_purple_yellow',
                'sort_order'   => 2,
                'is_active'    => true,
            ],
            [
                'title' => ['ar' => 'أهمية ٣', 'en' => 'Importance 3'],
                'desc'  => ['ar' => 'معلومة موجزة ثالثة.', 'en' => 'Third concise message.'],
                'button_label' => ['ar' => 'تواصل معنا', 'en' => 'Contact Us'],
                'icon_name'    => 'comments',
                'gradient_key' => 'purple_pink_yellow',
                'sort_order'   => 3,
                'is_active'    => true,
            ],
        ];

        foreach ($slides as $s) {
            HeroSlide::create($s);
        }
    }
}
