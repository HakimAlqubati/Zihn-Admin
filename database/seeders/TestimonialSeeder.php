<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        Testimonial::query()->delete();

        $items = [
            [
                'author_name'  => ['ar' => 'أحمد', 'en' => 'Ahmed'],
                'author_title' => ['ar' => 'مدير', 'en' => 'Manager'],
                'content'      => ['ar' => 'خدمة رائعة جدًا!', 'en' => 'Excellent service!'],
                'rating' => 5,
            ],
            [
                'author_name'  => ['ar' => 'سارة', 'en' => 'Sarah'],
                'author_title' => ['ar' => 'ممرضة', 'en' => 'Nurse'],
                'content'      => ['ar' => 'تجربة ممتازة.', 'en' => 'Very smooth.'],
                'rating' => 4,
            ],
        ];

        foreach ($items as $item) {
            Testimonial::create($item);
        }
    }
}
