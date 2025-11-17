<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    /**
     * Liste des avis pour un professeur
     */
    public function index(Request $request)
    {
        $request->validate([
            'professor_id' => 'required|exists:professor_profiles,id'
        ]);

        $reviews = Review::with(['student', 'appointment'])
            ->where('professor_id', $request->professor_id)
            ->visible()
            ->verified()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($reviews);
    }

    /**
     * Créer un nouvel avis
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'clarity_rating' => 'nullable|integer|min:1|max:5',
            'patience_rating' => 'nullable|integer|min:1|max:5',
            'punctuality_rating' => 'nullable|integer|min:1|max:5',
        ]);

        $appointment = Appointment::findOrFail($validated['appointment_id']);

        // Vérifications
        if ($appointment->student_id !== $user->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        if (!$appointment->canBeReviewed()) {
            throw ValidationException::withMessages([
                'appointment' => ['Ce rendez-vous n\'est pas éligible pour un avis.'],
            ]);
        }

        // Vérifier si un avis existe déjà
        if (Review::where('appointment_id', $validated['appointment_id'])->exists()) {
            throw ValidationException::withMessages([
                'appointment' => ['Un avis existe déjà pour ce rendez-vous.'],
            ]);
        }

        $review = Review::create([
            'professor_id' => $appointment->professor_id,
            'student_id' => $user->id,
            'appointment_id' => $validated['appointment_id'],
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'clarity_rating' => $validated['clarity_rating'],
            'patience_rating' => $validated['patience_rating'],
            'punctuality_rating' => $validated['punctuality_rating'],
            'is_verified' => true, // Puisque c'est lié à un vrai rendez-vous
        ]);

        // Mettre à jour la note moyenne du professeur
        $review->professor->updateAverageRating();

        return response()->json([
            'message' => 'Avis publié avec succès',
            'review' => $review->load('student')
        ], 201);
    }

    /**
     * Répondre à un avis (professeur)
     */
    public function respond(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $user = $request->user();

        // Vérifier que l'utilisateur est le professeur concerné
        if (!$user->isProfessor() || $review->professor->user_id !== $user->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        if ($review->hasResponse()) {
            throw ValidationException::withMessages([
                'review' => ['Vous avez déjà répondu à cet avis.'],
            ]);
        }

        $validated = $request->validate([
            'response' => 'required|string|max:1000'
        ]);

        $review->update([
            'professor_response' => $validated['response'],
            'responded_at' => now(),
        ]);

        return response()->json([
            'message' => 'Réponse publiée avec succès',
            'review' => $review
        ]);
    }

    /**
     * Supprimer un avis
     */
    public function destroy(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $user = $request->user();

        // Seul l'étudiant qui a écrit l'avis ou un admin peut le supprimer
        if ($review->student_id !== $user->id && !$user->isAdmin()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $review->update(['is_visible' => false]);

        // Mettre à jour la note moyenne du professeur
        $review->professor->updateAverageRating();

        return response()->json([
            'message' => 'Avis supprimé avec succès'
        ]);
    }
}
