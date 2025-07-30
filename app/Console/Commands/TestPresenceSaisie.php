<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Seance;
use App\Models\User;

class TestPresenceSaisie extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:presence-saisie {seance_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tester la récupération des étudiants pour la saisie des présences';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $seanceId = $this->argument('seance_id');

        if (!$seanceId) {
            // Trouver une séance B3DEV
            $seance = Seance::whereHas('classe', function($query) {
                $query->where('nom', 'B3DEV');
            })->with(['module', 'classe'])->first();

            if (!$seance) {
                $this->error("Aucune séance B3DEV trouvée.");
                return 1;
            }

            $seanceId = $seance->id;
        }

        $this->info("=== TEST SAISIE PRÉSENCES SÉANCE {$seanceId} ===");

        // Simuler la méthode du contrôleur
        $seance = Seance::with(['module', 'classe.etudiants', 'enseignant'])->find($seanceId);

        if (!$seance) {
            $this->error("Séance {$seanceId} non trouvée.");
            return 1;
        }

        $this->info("\n📊 INFORMATIONS SÉANCE:");
        $this->line("ID: {$seance->id}");
        $this->line("Module: " . ($seance->module ? $seance->module->nom : 'N/A'));
        $this->line("Classe: " . ($seance->classe ? $seance->classe->nom : 'N/A'));
        $this->line("Enseignant: " . ($seance->enseignant ? $seance->enseignant->prenom . ' ' . $seance->enseignant->nom : 'N/A'));

        $etudiants = collect();
        if ($seance->classe) {
            $etudiants = $seance->classe->etudiants;

            $this->info("\n📋 ÉTUDIANTS RÉCUPÉRÉS:");
            $this->line("Nombre d'étudiants: {$etudiants->count()}");

            if ($etudiants->count() > 0) {
                $this->line("Premiers 5 étudiants:");
                foreach ($etudiants->take(5) as $etudiant) {
                    $this->line("- {$etudiant->prenom} {$etudiant->nom} (ID: {$etudiant->id})");
                }
            } else {
                $this->warn("⚠️  Aucun étudiant trouvé !");

                // Debug supplémentaire
                $this->info("\n🔍 DEBUG RELATIONS:");
                $this->line("Classe chargée: " . ($seance->classe ? 'OUI' : 'NON'));
                $this->line("Classe ID: " . ($seance->classe ? $seance->classe->id : 'N/A'));
                $this->line("Classe nom: " . ($seance->classe ? $seance->classe->nom : 'N/A'));

                // Tester directement la relation
                if ($seance->classe) {
                    $etudiantsDirect = $seance->classe->etudiants()->get();
                    $this->line("Étudiants via relation directe: {$etudiantsDirect->count()}");
                }
            }
        } else {
            $this->error("❌ Aucune classe associée à cette séance.");
        }

        $this->info("\n✅ Test terminé.");
        return 0;
    }
}
