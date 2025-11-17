<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Informations professionnelles
            $table->json('subjects'); // ['math', 'physics', 'chemistry']
            $table->json('teaching_levels'); // ['primary', 'college', 'lycee', 'university']
            $table->integer('experience_years')->default(0);
            $table->decimal('hourly_rate', 10, 2)->nullable();

            // Localisation
            $table->string('location'); // Ville principale
            $table->json('zones')->nullable(); // Zones d'intervention

            // Statut et vérification
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_available')->default(true);
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');

            // Informations supplémentaires
            $table->text('bio')->nullable();
            $table->json('diplomas')->nullable(); // Diplômes et certifications
            $table->json('teaching_experience')->nullable(); // Expériences professionnelles
            $table->json('teaching_methodology')->nullable(); // Méthodologie d'enseignement

            // Statistiques
            $table->integer('total_reviews')->default(0);
            $table->decimal('average_rating', 3, 2)->default(0.00);
            $table->integer('completed_sessions')->default(0);

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index(['location', 'is_verified']);
            $table->index(['hourly_rate', 'is_available']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('professor_profiles');
    }
};
