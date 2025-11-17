<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'name' => 'Admin EduLink',
            'email' => 'admin@edulink.mg',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+261 34 12 345 67',
            'city' => 'Antananarivo',
            'bio' => 'Administrateur de la plateforme EduLink Madagascar',
        ]);

        // Étudiants
        $students = [
            [
                'name' => 'Marie Ravao',
                'email' => 'marie@example.mg',
                'password' => Hash::make('password'),
                'role' => 'student',
                'phone' => '+261 34 11 111 11',
                'city' => 'Antananarivo',
                'bio' => 'Étudiante en Licence de Mathématiques',
            ],
            [
                'name' => 'Jean Rakoto',
                'email' => 'jean@example.mg',
                'password' => Hash::make('password'),
                'role' => 'student',
                'phone' => '+261 34 22 222 22',
                'city' => 'Toamasina',
                'bio' => 'Étudiant en Terminale S',
            ],
            [
                'name' => 'Sarah Andriana',
                'email' => 'sarah@example.mg',
                'password' => Hash::make('password'),
                'role' => 'student',
                'phone' => '+261 34 33 333 33',
                'city' => 'Antsirabe',
                'bio' => 'Étudiante en Médecine',
            ],
        ];

        foreach ($students as $student) {
            User::create($student);
        }

        // Professeurs
        $professors = [
            [
                'name' => 'Dr. Andry Rabetokotany',
                'email' => 'andry@example.mg',
                'password' => Hash::make('password'),
                'role' => 'professor',
                'phone' => '+261 34 44 444 44',
                'city' => 'Antananarivo',
                'bio' => 'Docteur en Mathématiques avec 15 ans d\'expérience dans l\'enseignement',
            ],
            [
                'name' => 'Mme. Nirina Razafy',
                'email' => 'nirina@example.mg',
                'password' => Hash::make('password'),
                'role' => 'professor',
                'phone' => '+261 34 55 555 55',
                'city' => 'Antananarivo',
                'bio' => 'Professeure de Français et de Littérature',
            ],
            [
                'name' => 'Dr. Tovo Rajao',
                'email' => 'tovo@example.mg',
                'password' => Hash::make('password'),
                'role' => 'professor',
                'phone' => '+261 34 66 666 66',
                'city' => 'Toamasina',
                'bio' => 'Enseignant-chercheur en Physique-Chimie',
            ],
            [
                'name' => 'M. Hery Andrianarisoa',
                'email' => 'hery@example.mg',
                'password' => Hash::make('password'),
                'role' => 'professor',
                'phone' => '+261 34 77 777 77',
                'city' => 'Fianarantsoa',
                'bio' => 'Professeur d\'Anglais certifié',
            ],
            [
                'name' => 'Mme. Voahangy Rasoanaivo',
                'email' => 'voahangy@example.mg',
                'password' => Hash::make('password'),
                'role' => 'professor',
                'phone' => '+261 34 88 888 88',
                'city' => 'Mahajanga',
                'bio' => 'Enseignante de SVT et Biologie',
            ],
        ];

        foreach ($professors as $professor) {
            User::create($professor);
        }
    }
}
