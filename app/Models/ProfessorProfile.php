<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProfessorProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'subjects',
        'teaching_levels',
        'experience_years',
        'hourly_rate',
        'location',
        'zones',
        'is_verified',
        'is_available',
        'verification_status',
        'bio',
        'diplomas',
        'teaching_experience',
        'teaching_methodology',
        'total_reviews',
        'average_rating',
        'completed_sessions'
    ];

    protected $casts = [
        'subjects' => 'array',
        'teaching_levels' => 'array',
        'zones' => 'array',
        'diplomas' => 'array',
        'teaching_experience' => 'array',
        'teaching_methodology' => 'array',
        'is_verified' => 'boolean',
        'is_available' => 'boolean',
        'hourly_rate' => 'decimal:2',
        'average_rating' => 'decimal:2',
        'experience_years' => 'integer',
        'total_reviews' => 'integer',
        'completed_sessions' => 'integer',
    ];

    // RELATIONS

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les réservations
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'professor_id');
    }

    /**
     * Relation avec les avis
     */
    public function reviews()
    {
        return $this->hasMany(Review::class, 'professor_id');
    }

    /**
     * Relation avec les favoris
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'professor_id');
    }

    /**
     * Relation avec les documents de vérification
     */
    public function verificationDocuments()
    {
        return $this->hasMany(VerificationDocument::class, 'professor_id');
    }

    // SCOPES

    /**
     * Scope pour les professeurs vérifiés
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    /**
     * Scope pour les professeurs disponibles
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /**
     * Scope pour la recherche par localisation
     */
    public function scopeInLocation($query, $location)
    {
        return $query->where('location', 'like', "%{$location}%");
    }

    /**
     * Scope pour la recherche par matière
     */
    public function scopeTeachingSubject($query, $subject)
    {
        return $query->whereJsonContains('subjects', $subject);
    }

    /**
     * Scope pour la recherche par niveau
     */
    public function scopeTeachingLevel($query, $level)
    {
        return $query->whereJsonContains('teaching_levels', $level);
    }

    // MÉTHODES

    /**
     * Mettre à jour la note moyenne
     */
    public function updateAverageRating()
    {
        $average = $this->reviews()->avg('rating');
        $this->update([
            'average_rating' => $average ? round($average, 2) : 0,
            'total_reviews' => $this->reviews()->count()
        ]);
    }

    /**
     * Vérifier si le professeur a des documents en attente
     */
    public function hasPendingVerification()
    {
        return $this->verificationDocuments()
            ->where('status', 'pending')
            ->exists();
    }
}
