<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Specialist;

class SpecialistSeeder extends Seeder
{
    public function run(): void
    {
        Specialist::query()->delete();

        $specs = [
            [
                'name' => ['ar' => 'د. خالد', 'en' => 'Dr. Khaled'],
                'specialty' => ['ar' => 'أعصاب', 'en' => 'Neurology'],
                'bio' => ['ar' => 'خبير في طب الأعصاب.', 'en' => 'Expert in neurology.'],
                'phone' => '+967777000111',
                'whatsapp' => '+967777000111',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => ['ar' => 'د. ليلى', 'en' => 'Dr. Layla'],
                'specialty' => ['ar' => 'قلب', 'en' => 'Cardiology'],
                'bio' => ['ar' => 'استشارية أمراض القلب.', 'en' => 'Cardiology consultant.'],
                'phone' => '+967777000222',
                'whatsapp' => '+967777000222',
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($specs as $s) {
            Specialist::create($s);
        }
    }
}
