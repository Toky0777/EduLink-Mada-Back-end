<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerificationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'professor_id',
        'document_type',
        'file_path',
        'original_name',
        'status',
        'admin_notes',
        'verified_at',
        'verified_by'
    ];

    protected $casts = [
        'verified_at' => 'datetime'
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
     * Relation avec l'admin qui a vérifié
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // SCOPES

    /**
     * Scope par statut
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope pour les documents en attente
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope pour les documents approuvés
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // MÉTHODES

    /**
     * Types de documents autorisés
     */
    public static function getAllowedDocumentTypes()
    {
        return [
            'diploma' => 'Diplôme',
            'id_card' => "Carte d'identité",
            'teaching_certificate' => 'Certificat d\'enseignement',
            'resume' => 'CV',
            'other' => 'Autre'
        ];
    }

    /**
     * Vérifier si le document est approuvé
     */
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    /**
     * Obtenir le nom du type de document
     */
    public function getDocumentTypeNameAttribute()
    {
        $types = self::getAllowedDocumentTypes();
        return $types[$this->document_type] ?? $this->document_type;
    }
}
