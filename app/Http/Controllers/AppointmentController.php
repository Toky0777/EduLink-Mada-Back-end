<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ProfessorProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    /**
     * Liste des rendez-vous de l'utilisateur
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $type = $request->get('type', 'upcoming'); // upcoming, past, all

        if ($user->isProfessor()) {
            $query = Appointment::with(['student'])
                ->forProfessor($user->professorProfile->id);
        } else {
            $query = Appointment::with(['professor.user'])
                ->forStudent($user->id);
        }

        // Filtrer par type
        switch ($type) {
            case 'upcoming':
                $query->upcoming();
                break;
            case 'past':
                $query->past();
                break;
                // 'all' ne filtre pas
        }

        $appointments = $query->orderBy('appointment_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->paginate(10);

        return response()->json($appointments);
    }

    /**
     * Créer une nouvelle réservation
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->isProfessor()) {
            throw ValidationException::withMessages([
                'role' => ['Les professeurs ne peuvent pas créer de réservations.'],
            ]);
        }

        $validated = $request->validate([
            'professor_id' => 'required|exists:professor_profiles,id',
            'subject' => 'required|string|max:255',
            'level' => 'required|in:primary,college,lycee,university',
            'appointment_date' => 'required|date|after:today',
            'start_time' => 'required|date_format:H:i',
            'duration_minutes' => 'required|integer|min:30|max:240',
            'session_type' => 'required|in:in_person,online',
            'location' => 'required_if:session_type,in_person|string|max:255',
            'student_notes' => 'nullable|string|max:500',
        ]);

        $professor = ProfessorProfile::findOrFail($validated['professor_id']);

        // Vérifier la disponibilité du professeur
        if (!$professor->is_available) {
            throw ValidationException::withMessages([
                'professor' => ['Ce professeur n\'est pas disponible pour le moment.'],
            ]);
        }

        // Calculer l'heure de fin
        $startTime = \Carbon\Carbon::createFromFormat('H:i', $validated['start_time']);
        $endTime = $startTime->copy()->addMinutes($validated['duration_minutes']);

        // Vérifier les conflits de planning
        $conflictingAppointment = Appointment::forProfessor($professor->id)
            ->where('appointment_date', $validated['appointment_date'])
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime->copy()->subMinute()])
                    ->orWhereBetween('end_time', [$startTime->copy()->addMinute(), $endTime]);
            })
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($conflictingAppointment) {
            throw ValidationException::withMessages([
                'time' => ['Le professeur n\'est pas disponible à cet horaire.'],
            ]);
        }

        // Calculer le montant total
        $hours = $validated['duration_minutes'] / 60;
        $totalAmount = $professor->hourly_rate * $hours;

        $appointment = Appointment::create([
            'professor_id' => $professor->id,
            'student_id' => $user->id,
            'subject' => $validated['subject'],
            'level' => $validated['level'],
            'appointment_date' => $validated['appointment_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $endTime->format('H:i'),
            'duration_minutes' => $validated['duration_minutes'],
            'session_type' => $validated['session_type'],
            'location' => $validated['location'] ?? null,
            'hourly_rate' => $professor->hourly_rate,
            'total_amount' => $totalAmount,
            'student_notes' => $validated['student_notes'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Réservation créée avec succès',
            'appointment' => $appointment->load('professor.user')
        ], 201);
    }

    /**
     * Confirmer une réservation (par le professeur)
     */
    public function confirm(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        // Vérifier que l'utilisateur est le professeur concerné
        if ($request->user()->id !== $appointment->professor->user_id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        if ($appointment->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => ['Cette réservation ne peut pas être confirmée.'],
            ]);
        }

        $appointment->update([
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Réservation confirmée avec succès',
            'appointment' => $appointment
        ]);
    }

    /**
     * Annuler une réservation
     */
    public function cancel(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);
        $user = $request->user();

        // Vérifier les permissions
        $isProfessor = $user->isProfessor() && $appointment->professor->user_id === $user->id;
        $isStudent = !$user->isProfessor() && $appointment->student_id === $user->id;

        if (!$isProfessor && !$isStudent && !$user->isAdmin()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        if (!$appointment->canBeCancelled()) {
            throw ValidationException::withMessages([
                'status' => ['Cette réservation ne peut pas être annulée.'],
            ]);
        }

        $appointment->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $request->get('reason', 'Annulé par l\'utilisateur'),
        ]);

        return response()->json([
            'message' => 'Réservation annulée avec succès',
            'appointment' => $appointment
        ]);
    }

    /**
     * Marquer une réservation comme terminée
     */
    public function complete(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($request->user()->id !== $appointment->professor->user_id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $appointment->update([
            'status' => 'completed',
        ]);

        return response()->json([
            'message' => 'Réservation marquée comme terminée',
            'appointment' => $appointment
        ]);
    }
}
