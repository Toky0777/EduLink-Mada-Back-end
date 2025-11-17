<?php

namespace App\Http\Controllers;

use App\Models\ProfessorProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfessorController extends Controller
{
    /**
     * Liste tous les professeurs avec pagination
     */
    public function index(Request $request)
    {
        $query = ProfessorProfile::with('user')
            ->verified()
            ->available();

        // Filtres de recherche
        if ($request->has('subject') && $request->subject) {
            $query->teachingSubject($request->subject);
        }

        if ($request->has('location') && $request->location) {
            $query->inLocation($request->location);
        }

        if ($request->has('level') && $request->level) {
            $query->teachingLevel($request->level);
        }

        if ($request->has('min_rating') && $request->min_rating) {
            $query->where('average_rating', '>=', $request->min_rating);
        }

        // Tri des résultats
        $sort = $request->get('sort', 'created_at');
        $order = $request->get('order', 'desc');
        $query->orderBy($sort, $order);

        $professors = $query->paginate(12);

        return response()->json($professors);
    }

    /**
     * Recherche avancée des professeurs
     */
    public function search(Request $request)
    {
        $request->validate([
            'subject' => 'nullable|string',
            'location' => 'nullable|string',
            'level' => 'nullable|string',
            'min_rating' => 'nullable|numeric|min:1|max:5',
            'max_price' => 'nullable|numeric|min:0',
        ]);

        $query = ProfessorProfile::with('user')
            ->verified()
            ->available();

        if ($request->subject) {
            $query->teachingSubject($request->subject);
        }

        if ($request->location) {
            $query->inLocation($request->location);
        }

        if ($request->level) {
            $query->teachingLevel($request->level);
        }

        if ($request->min_rating) {
            $query->where('average_rating', '>=', $request->min_rating);
        }

        if ($request->max_price) {
            $query->where('hourly_rate', '<=', $request->max_price);
        }

        $professors = $query->orderBy('average_rating', 'desc')
            ->paginate(12);

        return response()->json($professors);
    }

    /**
     * Afficher un professeur spécifique
     */
    public function show($id)
    {
        $professor = ProfessorProfile::with(['user', 'reviews.student'])
            ->verified()
            ->findOrFail($id);

        return response()->json($professor);
    }

    /**
     * Mettre à jour le profil professeur
     */
    public function update(Request $request, $id)
    {
        // Vérifier que l'utilisateur peut modifier ce profil
        $professor = ProfessorProfile::findOrFail($id);

        if ($request->user()->id !== $professor->user_id && !$request->user()->isAdmin()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validated = $request->validate([
            'subjects' => 'nullable|array',
            'teaching_levels' => 'nullable|array',
            'hourly_rate' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'experience_years' => 'nullable|integer|min:0',
            'is_available' => 'nullable|boolean',
        ]);

        // Convertir les tableaux en JSON si nécessaire
        if (isset($validated['subjects'])) {
            $validated['subjects'] = json_encode($validated['subjects']);
        }

        if (isset($validated['teaching_levels'])) {
            $validated['teaching_levels'] = json_encode($validated['teaching_levels']);
        }

        $professor->update($validated);

        return response()->json([
            'message' => 'Profil mis à jour avec succès',
            'professor' => $professor->load('user')
        ]);
    }

    /**
     * Récupérer les professeurs populaires
     */
    public function popular()
    {
        $professors = ProfessorProfile::with('user')
            ->verified()
            ->available()
            ->orderBy('average_rating', 'desc')
            ->orderBy('total_reviews', 'desc')
            ->take(8)
            ->get();

        if ($professors->isEmpty()) {
            return response()->json(['message' => 'Aucun professeur populaire trouvé'], 404);
        }

        return response()->json($professors);
    }
}
