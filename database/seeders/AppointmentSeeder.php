<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\Specialist;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        Appointment::query()->delete();

        if ($spec = Specialist::first()) {
            Appointment::create([
                'specialist_id' => $spec->id,
                'name' => 'Ali',
                'phone' => '+967777000999',
                'email' => 'ali@example.com',
                'scheduled_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'pending',
                'notes' => 'First appointment test',
            ]);
        }
    }
}
