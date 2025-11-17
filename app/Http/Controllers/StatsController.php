<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ProfessorProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    /**
     * Statistiques générales de la plateforme
     */
    public function platformStats()
    {
        $totalProfessors = ProfessorProfile::verified()->count();
        $totalStudents = User::students()->count();
        $totalAppointments = Appointment::count();
        $completedAppointments = Appointment::where('status', 'completed')->count();

        return response()->json([
            'total_professors' => $totalProfessors,
            'total_students' => $totalStudents,
            'total_appointments' => $totalAppointments,
            'completed_appointments' => $completedAppointments,
        ]);
    }

    /**
     * Statistiques pour un professeur
     */
    public function professorStats(Request $request)
    {
        $user = $request->user();

        if (!$user->isProfessor()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $professor = $user->professorProfile;

        $stats = [
            'total_appointments' => $professor->appointments()->count(),
            'completed_sessions' => $professor->completed_sessions,
            'average_rating' => $professor->average_rating,
            'total_reviews' => $professor->total_reviews,
            'monthly_appointments' => $professor->appointments()
                ->whereMonth('created_at', now()->month)
                ->count(),
        ];

        return response()->json($stats);
    }
}
