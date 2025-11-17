<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\ProfessorProfile;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Liste des favoris de l'utilisateur
     */
    public function index(Request $request)
    {
        $favorites = Favorite::with(['professor.user'])
            ->forUser($request->user()->id)
            ->get();

        return response()->json($favorites);
    }

    /**
     * Ajouter un professeur aux favoris
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'professor_id' => 'required|exists:professor_profiles,id'
        ]);

        // Vérifier si déjà en favori
        $existingFavorite = Favorite::where('user_id', $request->user()->id)
            ->where('professor_id', $validated['professor_id'])
            ->first();

        if ($existingFavorite) {
            return response()->json([
                'message' => 'Ce professeur est déjà dans vos favoris'
            ], 409);
        }

        $favorite = Favorite::create([
            'user_id' => $request->user()->id,
            'professor_id' => $validated['professor_id'],
        ]);

        return response()->json([
            'message' => 'Professeur ajouté aux favoris',
            'favorite' => $favorite->load('professor.user')
        ], 201);
    }

    /**
     * Retirer un professeur des favoris
     */
    public function destroy(Request $request, $id)
    {
        $favorite = Favorite::where('user_id', $request->user()->id)
            ->where('professor_id', $id)
            ->firstOrFail();

        $favorite->delete();

        return response()->json([
            'message' => 'Professeur retiré des favoris'
        ]);
    }

    /**
     * Vérifier si un professeur est en favori
     */
    public function check(Request $request, $professorId)
    {
        $isFavorite = Favorite::where('user_id', $request->user()->id)
            ->where('professor_id', $professorId)
            ->exists();

        return response()->json(['is_favorite' => $isFavorite]);
    }
}
