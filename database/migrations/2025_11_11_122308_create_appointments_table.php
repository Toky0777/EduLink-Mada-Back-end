<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professor_id')->constrained('professor_profiles')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');

            // Détails de la réservation
            $table->string('subject');
            $table->enum('level', ['primary', 'college', 'lycee', 'university']);
            $table->date('appointment_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('duration_minutes'); // Durée en minutes

            // Localisation
            $table->enum('session_type', ['in_person', 'online'])->default('in_person');
            $table->string('location')->nullable(); // Adresse physique ou lien en ligne

            // Tarification
            $table->decimal('hourly_rate', 10, 2);
            $table->decimal('total_amount', 10, 2);

            // Statut
            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled',
                'completed',
                'no_show'
            ])->default('pending');

            // Communication
            $table->text('student_notes')->nullable(); // Demandes spéciales de l'étudiant
            $table->text('professor_notes')->nullable(); // Notes du professeur

            // Timestamps
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();

            $table->timestamps();

            // Index
            $table->index(['professor_id', 'appointment_date']);
            $table->index(['student_id', 'status']);
            $table->index(['appointment_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
