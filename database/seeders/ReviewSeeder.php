<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        $completedAppointments = Appointment::where('status', 'completed')->get();

        $reviews = [
            [
                'appointment_id' => $completedAppointments->first()->id,
                'rating' => 5,
                'comment' => 'Professeur exceptionnel ! Très clair dans ses explications et très patient. Je recommande vivement.',
                'clarity_rating' => 5,
                'patience_rating' => 5,
                'punctuality_rating' => 5,
                'is_verified' => true,
            ],
            [
                'appointment_id' => $completedAppointments->skip(1)->first()->id,
                'rating' => 4,
                'comment' => 'Bon professeur, méthodologie intéressante. Un peu rapide parfois dans les explications.',
                'clarity_rating' => 4,
                'patience_rating' => 3,
                'punctuality_rating' => 5,
                'is_verified' => true,
            ],
        ];

        foreach ($reviews as $reviewData) {
            $appointment = Appointment::find($reviewData['appointment_id']);

            Review::create(array_merge($reviewData, [
                'professor_id' => $appointment->professor_id,
                'student_id' => $appointment->student_id,
            ]));
        }

        // Mettre à jour les notes moyennes des professeurs
        $professors = \App\Models\ProfessorProfile::all();
        foreach ($professors as $professor) {
            $professor->updateAverageRating();
        }
    }
}
