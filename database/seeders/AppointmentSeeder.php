<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\ProfessorProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run()
    {
        $students = User::where('role', 'student')->get();
        $professors = ProfessorProfile::all();

        $appointments = [
            [
                'professor_id' => $professors->where('user.email', 'andry@example.mg')->first()->id,
                'student_id' => $students->where('email', 'marie@example.mg')->first()->id,
                'subject' => 'Mathématiques',
                'level' => 'university',
                'appointment_date' => Carbon::now()->subDays(5),
                'start_time' => '14:00',
                'duration_minutes' => 120,
                'session_type' => 'in_person',
                'location' => 'Université d\'Antananarivo, Amphi A',
                'hourly_rate' => 25000,
                'total_amount' => 50000,
                'status' => 'completed',
                'confirmed_at' => Carbon::now()->subDays(6),
            ],
            [
                'professor_id' => $professors->where('user.email', 'nirina@example.mg')->first()->id,
                'student_id' => $students->where('email', 'jean@example.mg')->first()->id,
                'subject' => 'Français',
                'level' => 'lycee',
                'appointment_date' => Carbon::now()->subDays(3),
                'start_time' => '16:00',
                'duration_minutes' => 90,
                'session_type' => 'online',
                'location' => 'Zoom Meeting',
                'hourly_rate' => 18000,
                'total_amount' => 27000,
                'status' => 'completed',
                'confirmed_at' => Carbon::now()->subDays(4),
            ],
            [
                'professor_id' => $professors->where('user.email', 'tovo@example.mg')->first()->id,
                'student_id' => $students->where('email', 'sarah@example.mg')->first()->id,
                'subject' => 'Physique',
                'level' => 'university',
                'appointment_date' => Carbon::now()->addDays(2),
                'start_time' => '10:00',
                'duration_minutes' => 120,
                'session_type' => 'in_person',
                'location' => 'Campus Universitaire, Toamasina',
                'hourly_rate' => 22000,
                'total_amount' => 44000,
                'status' => 'confirmed',
                'confirmed_at' => Carbon::now()->subDays(1),
            ],
            [
                'professor_id' => $professors->where('user.email', 'hery@example.mg')->first()->id,
                'student_id' => $students->where('email', 'marie@example.mg')->first()->id,
                'subject' => 'Anglais',
                'level' => 'university',
                'appointment_date' => Carbon::now()->addDays(5),
                'start_time' => '15:00',
                'duration_minutes' => 60,
                'session_type' => 'online',
                'location' => 'Google Meet',
                'hourly_rate' => 15000,
                'total_amount' => 15000,
                'status' => 'pending',
            ],
        ];

        foreach ($appointments as $appointment) {
            $endTime = Carbon::createFromFormat('H:i', $appointment['start_time'])
                ->addMinutes($appointment['duration_minutes'])
                ->format('H:i');

            Appointment::create(array_merge($appointment, ['end_time' => $endTime]));
        }
    }
}
