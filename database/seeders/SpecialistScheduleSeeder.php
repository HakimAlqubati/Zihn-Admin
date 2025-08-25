<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Specialist;
use App\Models\SpecialistSchedule;

class SpecialistScheduleSeeder extends Seeder
{
    public function run(): void
    {
        SpecialistSchedule::query()->delete();

        foreach (Specialist::all() as $spec) {
            foreach ([0,2,4] as $day) { // Sun, Tue, Thu
                SpecialistSchedule::create([
                    'specialist_id' => $spec->id,
                    'weekday' => $day,
                    'start_time' => '09:00',
                    'end_time' => '13:00',
                    'slot_minutes' => 30,
                    'is_active' => true,
                ]);
            }
        }
    }
}
