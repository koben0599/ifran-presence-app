<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AnneeScolaire;
use Carbon\Carbon;

class AnneesScolairesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $annees = [
            [
                'nom' => '2023-2024',
                'date_debut' => '2023-09-01',
                'date_fin' => '2024-08-31',
                'est_actif' => false,
                'description' => 'Année scolaire 2023-2024'
            ],
            [
                'nom' => '2024-2025',
                'date_debut' => '2024-09-01',
                'date_fin' => '2025-08-31',
                'est_actif' => true,
                'description' => 'Année scolaire 2024-2025 (année actuelle)'
            ],
            [
                'nom' => '2025-2026',
                'date_debut' => '2025-09-01',
                'date_fin' => '2026-08-31',
                'est_actif' => false,
                'description' => 'Année scolaire 2025-2026'
            ]
        ];

        foreach ($annees as $annee) {
            AnneeScolaire::create($annee);
        }
    }
}
