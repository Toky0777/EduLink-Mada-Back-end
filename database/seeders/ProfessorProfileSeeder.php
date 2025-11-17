<?php

namespace Database\Seeders;

use App\Models\ProfessorProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProfessorProfileSeeder extends Seeder
{
    public function run()
    {
        $professors = User::where('role', 'professor')->get();

        $profiles = [
            [
                'user_id' => $professors->where('email', 'andry@example.mg')->first()->id,
                'subjects' => ['Mathématiques', 'Physique'],
                'teaching_levels' => ['college', 'lycee', 'university'],
                'experience_years' => 15,
                'hourly_rate' => 25000,
                'location' => 'Antananarivo',
                'zones' => ['Analakely', 'Andraharo', 'Ankadindratombo'],
                'is_verified' => true,
                'verification_status' => 'verified',
                'bio' => 'Docteur en Mathématiques, spécialisé en algèbre et analyse. J\'enseigne avec passion depuis 15 ans.',
                'diplomas' => [
                    ['name' => 'Doctorat en Mathématiques', 'year' => 2010],
                    ['name' => 'Master en Physique', 'year' => 2006]
                ],
                'teaching_experience' => [
                    ['institution' => 'Université d\'Antananarivo', 'years' => 10],
                    ['institution' => 'Lycée Jules Ferry', 'years' => 5]
                ],
                'average_rating' => 4.8,
                'total_reviews' => 12,
                'completed_sessions' => 45,
            ],
            [
                'user_id' => $professors->where('email', 'nirina@example.mg')->first()->id,
                'subjects' => ['Français', 'Malagasy'],
                'teaching_levels' => ['primary', 'college', 'lycee'],
                'experience_years' => 8,
                'hourly_rate' => 18000,
                'location' => 'Antananarivo',
                'zones' => ['Ambohijatovo', 'Isoraka', 'Ankadifotsy'],
                'is_verified' => true,
                'verification_status' => 'verified',
                'bio' => 'Professeure de français et malagasy, passionnée par la littérature et la transmission du savoir.',
                'diplomas' => [
                    ['name' => 'Master en Lettres Modernes', 'year' => 2014],
                    ['name' => 'Certificat d\'Aptitude au Professorat', 'year' => 2015]
                ],
                'average_rating' => 4.6,
                'total_reviews' => 8,
                'completed_sessions' => 32,
            ],
            [
                'user_id' => $professors->where('email', 'tovo@example.mg')->first()->id,
                'subjects' => ['Physique', 'Chimie'],
                'teaching_levels' => ['lycee', 'university'],
                'experience_years' => 12,
                'hourly_rate' => 22000,
                'location' => 'Toamasina',
                'zones' => ['Centre-ville', 'Tanamakoa', 'Mangarano'],
                'is_verified' => true,
                'verification_status' => 'verified',
                'bio' => 'Enseignant-chercheur en physique-chimie, spécialiste des sciences expérimentales.',
                'diplomas' => [
                    ['name' => 'Doctorat en Chimie', 'year' => 2012],
                    ['name' => 'Master en Physique', 'year' => 2008]
                ],
                'average_rating' => 4.7,
                'total_reviews' => 15,
                'completed_sessions' => 52,
            ],
            [
                'user_id' => $professors->where('email', 'hery@example.mg')->first()->id,
                'subjects' => ['Anglais', 'Espagnol'],
                'teaching_levels' => ['primary', 'college', 'lycee', 'university'],
                'experience_years' => 6,
                'hourly_rate' => 15000,
                'location' => 'Fianarantsoa',
                'zones' => ['Ambalavao', 'Antsenakely', 'Andoharanofotsy'],
                'is_verified' => true,
                'verification_status' => 'verified',
                'bio' => 'Professeur bilingue anglais-espagnol avec une méthodologie interactive et moderne.',
                'diplomas' => [
                    ['name' => 'Licence en Langues Étrangères', 'year' => 2016],
                    ['name' => 'Certificat TEFL', 'year' => 2017]
                ],
                'average_rating' => 4.5,
                'total_reviews' => 6,
                'completed_sessions' => 28,
            ],
            [
                'user_id' => $professors->where('email', 'voahangy@example.mg')->first()->id,
                'subjects' => ['SVT', 'Chimie'],
                'teaching_levels' => ['college', 'lycee'],
                'experience_years' => 9,
                'hourly_rate' => 20000,
                'location' => 'Mahajanga',
                'zones' => ['Centre-ville', 'Amborovy', 'Marolaka'],
                'is_verified' => true,
                'verification_status' => 'verified',
                'bio' => 'Enseignante en sciences de la vie et de la terre, passionnée par la biologie et l\'écologie.',
                'diplomas' => [
                    ['name' => 'Master en Biologie', 'year' => 2013],
                    ['name' => 'Certificat d\'Enseignement', 'year' => 2014]
                ],
                'average_rating' => 4.9,
                'total_reviews' => 10,
                'completed_sessions' => 38,
            ],
        ];

        foreach ($profiles as $profile) {
            ProfessorProfile::create($profile);
        }
    }
}
