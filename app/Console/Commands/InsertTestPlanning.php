<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InsertTestPlanning extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'insert:test-planning';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Insérer un planning de test complet pour B1DEV avec tous les types de cours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Insertion d\'un planning de test complet pour B1DEV...');

        $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
        $types = ['présentiel', 'elearning', 'workshop'];
        $modules = [1, 2]; // Deux modules différents
        $enseignants = [10, 11]; // Deux enseignants différents
        $classeId = 15; // B1DEV

                $seancesCreees = 0;
        $dateDebutSemaine = '2025-07-21';
        $dateFinSemaine = '2025-07-27';
        $semaineAnnee = 30; // Semaine 30 de 2025

        foreach ($jours as $i => $jour) {
            // Créneaux variés pour éviter les conflits
            $creneaux = [
                ['09:00:00', '10:30:00'], // Matin 1
                ['10:30:00', '12:00:00'], // Matin 2
                ['14:00:00', '15:30:00'], // Après-midi 1
                ['15:30:00', '17:00:00'], // Après-midi 2
            ];

            foreach ($creneaux as $j => $creneau) {
                $type = $types[($i + $j) % 3];
                $moduleId = $modules[$j % 2];
                $enseignantId = $enseignants[$j % 2];

                DB::table('emploi_du_temps')->insert([
                    'jour_semaine' => $jour,
                    'heure_debut' => $creneau[0],
                    'heure_fin' => $creneau[1],
                    'module_id' => $moduleId,
                    'classe_id' => $classeId,
                    'enseignant_id' => $enseignantId,
                    'type' => $type,
                    'salle' => 'Salle ' . ($i + 1),
                    'date_debut_semaine' => $dateDebutSemaine,
                    'date_fin_semaine' => $dateFinSemaine,
                    'semaine_annee' => $semaineAnnee,
                    'est_publie' => true,
                    'statut' => 'publie',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $seancesCreees++;
            }
        }

        $this->info("✅ Planning complet inséré pour B1DEV !");
        $this->info("- {$seancesCreees} séances créées (4 par jour)");
        $this->info("- Types de cours: présentiel, e-learning, workshop");
        $this->info("- Horaires: 09h-10h30, 10h30-12h, 14h-15h30, 15h30-17h");
        $this->info("- Aucun conflit d'horaires dans la classe");
        $this->info("");
        $this->info("Recharge maintenant la page du dashboard étudiant pour voir le résultat !");
    }
}
