<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'professor_id',
        'student_id',
        'appointment_id',
        'rating',
        'comment',
        'clarity_rating',
        'patience_rating',
        'punctuality_rating',
        'is_verified',
        'is_visible',
        'professor_response',
        'responded_at'
    ];

    protected $casts = [
        'rating' => 'integer',
        'clarity_rating' => 'integer',
        'patience_rating' => 'integer',
        'punctuality_rating' => 'integer',
        'is_verified' => 'boolean',
        'is_visible' => 'boolean',
        'responded_at' => 'datetime'
    ];

    // RELATIONS

    /**
     * Relation avec le professeur
     */
    public function professor()
    {
        return $this->belongsTo(ProfessorProfile::class, 'professor_id');
    }

    /**
     * Relation avec l'étudiant
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Relation avec le rendez-vous
     */
    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }

    // SCOPES

    /**
     * Scope pour les avis vérifiés
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    /**
     * Scope pour les avis visibles
     */
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    /**
     * Scope pour les avis avec réponse
     */
    public function scopeWithResponse($query)
    {
        return $query->whereNotNull('professor_response');
    }

    /**
     * Scope par note
     */
    public function scopeByRating($query, $minRating)
    {
        return $query->where('rating', '>=', $minRating);
    }

    // MÉTHODES

    /**
     * Calculer la note moyenne détaillée
     */
    public function getDetailedRatingAttribute()
    {
        $ratings = [
            $this->clarity_rating,
            $this->patience_rating,
            $this->punctuality_rating
        ];

        $validRatings = array_filter($ratings);

        return count($validRatings) > 0 ?
            array_sum($validRatings) / count($validRatings) :
            $this->rating;
    }

    /**
     * Vérifier si l'avis a une réponse
     */
    public function hasResponse()
    {
        return !is_null($this->professor_response);
    }
}
