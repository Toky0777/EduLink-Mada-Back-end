<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professor_id')->constrained('professor_profiles')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('appointment_id')->constrained()->onDelete('cascade');

            // Évaluation
            $table->integer('rating'); // 1-5
            $table->text('comment')->nullable();

            // Évaluation détaillée (optionnelle)
            $table->integer('clarity_rating')->nullable(); // 1-5
            $table->integer('patience_rating')->nullable(); // 1-5
            $table->integer('punctuality_rating')->nullable(); // 1-5

            // Métadonnées
            $table->boolean('is_verified')->default(false); // Vérifié si issu d'un vrai cours
            $table->boolean('is_visible')->default(true);

            // Réponse du professeur
            $table->text('professor_response')->nullable();
            $table->timestamp('responded_at')->nullable();

            $table->timestamps();

            // Contrainte d'unicité : un étudiant ne peut noter qu'une fois par réservation
            $table->unique(['appointment_id', 'student_id']);

            // Index
            $table->index(['professor_id', 'rating']);
            $table->index(['is_verified', 'is_visible']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
