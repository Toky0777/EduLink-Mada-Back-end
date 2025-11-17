<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubjectSeeder extends Seeder
{
    public function run()
    {
        $subjects = [
            // Scientifique
            ['name' => 'Mathématiques', 'category' => 'Scientifique', 'order' => 1],
            ['name' => 'Physique', 'category' => 'Scientifique', 'order' => 2],
            ['name' => 'Chimie', 'category' => 'Scientifique', 'order' => 3],
            ['name' => 'SVT', 'category' => 'Scientifique', 'order' => 4],
            ['name' => 'Informatique', 'category' => 'Scientifique', 'order' => 5],

            // Littéraire
            ['name' => 'Français', 'category' => 'Littéraire', 'order' => 6],
            ['name' => 'Malagasy', 'category' => 'Littéraire', 'order' => 7],
            ['name' => 'Anglais', 'category' => 'Littéraire', 'order' => 8],
            ['name' => 'Histoire-Géographie', 'category' => 'Littéraire', 'order' => 9],
            ['name' => 'Philosophie', 'category' => 'Littéraire', 'order' => 10],

            // Langues
            ['name' => 'Espagnol', 'category' => 'Langue', 'order' => 11],
            ['name' => 'Allemand', 'category' => 'Langue', 'order' => 12],
            ['name' => 'Chinois', 'category' => 'Langue', 'order' => 13],

            // Universitaire
            ['name' => 'Économie', 'category' => 'Universitaire', 'order' => 14],
            ['name' => 'Droit', 'category' => 'Universitaire', 'order' => 15],
            ['name' => 'Médecine', 'category' => 'Universitaire', 'order' => 16],
            ['name' => 'Ingénierie', 'category' => 'Universitaire', 'order' => 17],
        ];

        foreach ($subjects as $subject) {
            Subject::create([
                'name' => $subject['name'],
                'slug' => Str::slug($subject['name']),
                'category' => $subject['category'],
                'description' => "Cours de {$subject['name']} pour tous les niveaux",
                'is_active' => true,
                'order' => $subject['order']
            ]);
        }
    }
}
