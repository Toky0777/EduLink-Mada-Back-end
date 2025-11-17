<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'professor_id',
        'student_id',
        'subject',
        'level',
        'appointment_date',
        'start_time',
        'end_time',
        'duration_minutes',
        'session_type',
        'location',
        'hourly_rate',
        'total_amount',
        'status',
        'student_notes',
        'professor_notes',
        'confirmed_at',
        'cancelled_at',
        'cancellation_reason'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'hourly_rate' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'duration_minutes' => 'integer'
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
     * Relation avec l'avis (un cours peut avoir un avis)
     */
    public function review()
    {
        return $this->hasOne(Review::class, 'appointment_id');
    }

    // SCOPES

    /**
     * Scope pour les rendez-vous à venir
     */
    public function scopeUpcoming($query)
    {
        return $query->where('appointment_date', '>=', now()->toDateString())
            ->whereIn('status', ['pending', 'confirmed']);
    }

    /**
     * Scope pour les rendez-vous passés
     */
    public function scopePast($query)
    {
        return $query->where('appointment_date', '<', now()->toDateString())
            ->orWhere(function ($q) {
                $q->where('appointment_date', now()->toDateString())
                    ->where('end_time', '<', now()->toTimeString());
            });
    }

    /**
     * Scope par statut
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope pour les rendez-vous d'un professeur
     */
    public function scopeForProfessor($query, $professorId)
    {
        return $query->where('professor_id', $professorId);
    }

    /**
     * Scope pour les rendez-vous d'un étudiant
     */
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    // MÉTHODES

    /**
     * Calculer le montant total
     */
    public function calculateTotalAmount()
    {
        $hours = $this->duration_minutes / 60;
        return $this->hourly_rate * $hours;
    }

    /**
     * Vérifier si le rendez-vous peut être annulé
     */
    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'confirmed']) &&
            $this->appointment_date > now()->addHours(24);
    }

    /**
     * Vérifier si le rendez-vous est éligible pour un avis
     */
    public function canBeReviewed()
    {
        return $this->status === 'completed' &&
            !$this->review &&
            $this->appointment_date < now()->subHours(1);
    }
}
