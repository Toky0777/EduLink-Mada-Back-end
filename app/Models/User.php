<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
        'address',
        'city',
        'date_of_birth',
        'bio',
        'is_active',
        'last_login_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // RELATIONS

    /**
     * Relation pour les utilisateurs qui sont des professeurs
     */
    public function professorProfile()
    {
        return $this->hasOne(ProfessorProfile::class);
    }

    /**
     * Relation pour les réservations où l'utilisateur est étudiant
     */
    public function studentAppointments()
    {
        return $this->hasMany(Appointment::class, 'student_id');
    }

    /**
     * Relation pour les avis laissés par l'utilisateur
     */
    public function reviewsWritten()
    {
        return $this->hasMany(Review::class, 'student_id');
    }

    /**
     * Relation pour les favoris de l'utilisateur
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    /**
     * Vérifie si l'utilisateur est un professeur
     */
    public function isProfessor()
    {
        return $this->role === 'professor';
    }

    /**
     * Vérifie si l'utilisateur est un administrateur
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Scope pour les professeurs
     */
    public function scopeProfessors($query)
    {
        return $query->where('role', 'professor');
    }

    /**
     * Scope pour les étudiants
     */
    public function scopeStudents($query)
    {
        return $query->where('role', 'student');
    }
}
