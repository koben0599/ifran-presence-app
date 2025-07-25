<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'nom' => 'Super',
                'prenom' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('secret'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'Claire',
                'prenom' => 'Coordinateur',
                'email' => 'coordo@example.com',
                'password' => Hash::make('secret'),
                'role' => 'coordinateur',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'Paul',
                'prenom' => 'Professeur',
                'email' => 'prof@example.com',
                'password' => Hash::make('secret'),
                'role' => 'enseignant',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'Emma',
                'prenom' => 'Etudiante',
                'email' => 'etudiant@example.com',
                'password' => Hash::make('secret'),
                'role' => 'etudiant',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'Pierre',
                'prenom' => 'Parent',
                'email' => 'parent@example.com',
                'password' => Hash::make('secret'),
                'role' => 'parent',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'TestAdmin',
                'prenom' => 'Nouvel',
                'email' => 'newadmin@example.com',
                'password' => Hash::make('secret'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'TestCoordo',
                'prenom' => 'Nouvel',
                'email' => 'newcoordo@example.com',
                    'password' => Hash::make('secret'),
                'role' => 'coordinateur',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'TestProf',
                'prenom' => 'Nouvel',
                'email' => 'newprof@example.com',
                    'password' => Hash::make('secret'),
                'role' => 'enseignant',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'TestEtu',
                'prenom' => 'Nouvel',
                'email' => 'newetudiant@example.com',
                    'password' => Hash::make('secret'),
                    'role' => 'etudiant',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'TestParent',
                'prenom' => 'Nouvel',
                'email' => 'newparent@example.com',
                    'password' => Hash::make('secret'),
                'role' => 'parent',
                'created_at' => now(),
                'updated_at' => now(),
            ],
                ]);
    }
}
