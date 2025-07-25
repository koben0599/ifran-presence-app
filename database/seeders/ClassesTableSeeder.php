<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ClassesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('fr_FR');
        $classes = \App\Models\Classe::all();

        foreach ($classes as $classe) {
            for ($i = 1; $i <= 10; $i++) { // 10 nouveaux étudiants par classe à chaque exécution
                $email = $faker->unique()->userName . '+' . uniqid() . '@' . $faker->safeEmailDomain();
                $etudiant = \App\Models\User::create([
                    'nom' => $faker->lastName,
                    'prenom' => $faker->firstName,
                    'email' => $email,
                    'password' => bcrypt('password'),
                    'role' => 'etudiant',
                    'classe_id' => $classe->id,
                ]);
                // Associe l'étudiant à la classe via la table pivot
                $classe->etudiants()->syncWithoutDetaching([$etudiant->id]);
            }
        }
    }
} 