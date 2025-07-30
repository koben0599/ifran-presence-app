<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Classe;
use App\Models\User;

class LimitStudentsPerClass extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'classes:limit-students {--limit=30 : Nombre maximum d\'étudiants par classe} {--force : Forcer le nettoyage sans confirmation} {--dry-run : Afficher seulement l\'analyse sans nettoyer}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Limiter le nombre d\'étudiants par classe';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limit = (int) $this->option('limit');

        $this->info("=== LIMITATION DES ÉTUDIANTS À {$limit} PAR CLASSE ===");

        // 1. Analyser la situation actuelle
        $this->info("\n📊 ANALYSE ACTUELLE :");
        $classes = Classe::withCount('etudiants')->get();

        $totalEtudiants = 0;
        $classesAvecTropDetudiants = [];

        foreach ($classes as $classe) {
            $this->line("- {$classe->nom}: {$classe->etudiants_count} étudiants");
            $totalEtudiants += $classe->etudiants_count;

            if ($classe->etudiants_count > $limit) {
                $classesAvecTropDetudiants[] = $classe;
            }
        }

        $this->info("\n📈 TOTAL: {$totalEtudiants} étudiants dans toutes les classes");
        $this->warn("⚠️  Classes avec plus de {$limit} étudiants: " . count($classesAvecTropDetudiants));

        if (empty($classesAvecTropDetudiants)) {
            $this->info("\n✅ Toutes les classes ont déjà {$limit} étudiants ou moins.");
            return 0;
        }

        if ($this->option('dry-run')) {
            $this->info("\n=== MODE DRY-RUN ===");
            $this->info("Aucune modification effectuée. Utilisez --force pour procéder au nettoyage.");
            return 0;
        }

        $this->info("\n=== PLAN DE NETTOYAGE ===");
        $this->line("Pour chaque classe avec plus de {$limit} étudiants, nous allons :");
        $this->line("1. Garder les {$limit} premiers étudiants (par ordre d'ID)");
        $this->line("2. Supprimer les relations des étudiants excédentaires");
        $this->line("3. Supprimer les étudiants qui ne sont plus dans aucune classe");

        if (!$this->option('force')) {
            if (!$this->confirm("Voulez-vous procéder au nettoyage ?")) {
                $this->info("Nettoyage annulé.");
                return 0;
            }
        }

        $this->info("\n=== NETTOYAGE EN COURS ===");

        $etudiantsSupprimes = 0;
        $relationsSupprimees = 0;

        foreach ($classesAvecTropDetudiants as $classe) {
            $this->info("\n🧹 Traitement de la classe : {$classe->nom}");

            // Récupérer tous les étudiants de cette classe, triés par ID
            $etudiants = $classe->etudiants()->orderBy('users.id')->get();
            $nombreEtudiants = $etudiants->count();

            $this->line("  📊 {$nombreEtudiants} étudiants trouvés");

            if ($nombreEtudiants <= $limit) {
                $this->info("  ✅ Pas de nettoyage nécessaire (≤ {$limit} étudiants)");
                continue;
            }

            // Garder les premiers étudiants
            $etudiantsAGarder = $etudiants->take($limit);
            $etudiantsASupprimer = $etudiants->slice($limit);

            $this->info("  ✅ {$limit} étudiants conservés");
            $this->warn("  🗑️  " . $etudiantsASupprimer->count() . " étudiants à supprimer");

            // Supprimer les relations des étudiants excédentaires
            foreach ($etudiantsASupprimer as $etudiant) {
                // Supprimer la relation avec cette classe
                DB::table('classe_user')
                    ->where('user_id', $etudiant->id)
                    ->where('classe_id', $classe->id)
                    ->delete();

                $relationsSupprimees++;

                // Vérifier si l'étudiant est encore dans d'autres classes
                $autresClasses = DB::table('classe_user')
                    ->where('user_id', $etudiant->id)
                    ->count();

                if ($autresClasses == 0) {
                    // L'étudiant n'est plus dans aucune classe, le supprimer
                    // D'abord supprimer les présences associées
                    DB::table('presences')->where('etudiant_id', $etudiant->id)->delete();

                    // Supprimer l'étudiant
                    $etudiant->delete();
                    $etudiantsSupprimes++;
                    $this->line("    🗑️  Étudiant ID {$etudiant->id} supprimé (plus dans aucune classe)");
                } else {
                    $this->line("    ⚠️  Étudiant ID {$etudiant->id} conservé (dans {$autresClasses} autre(s) classe(s))");
                }
            }
        }

        $this->info("\n=== VÉRIFICATION FINALE ===");

        // Vérifier le résultat
        $classesFinales = Classe::withCount('etudiants')->get();
        $totalEtudiantsFinal = 0;

        $this->info("📊 RÉSULTAT FINAL :");
        foreach ($classesFinales as $classe) {
            $this->line("- {$classe->nom}: {$classe->etudiants_count} étudiants");
            $totalEtudiantsFinal += $classe->etudiants_count;

            if ($classe->etudiants_count > $limit) {
                $this->warn("  ⚠️  ATTENTION: Cette classe a encore plus de {$limit} étudiants !");
            }
        }

        $this->info("\n📈 TOTAL FINAL: {$totalEtudiantsFinal} étudiants");
        $this->info("📊 RÉSUMÉ DU NETTOYAGE :");
        $this->line("- Relations supprimées : {$relationsSupprimees}");
        $this->line("- Étudiants supprimés : {$etudiantsSupprimes}");
        $this->line("- Étudiants supprimés du total : " . ($totalEtudiants - $totalEtudiantsFinal));

        $this->info("\n✅ Nettoyage terminé !");
        return 0;
    }
}
