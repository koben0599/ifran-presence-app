<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class CleanUnassignedStudents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'students:clean-unassigned {--force : Forcer le nettoyage sans confirmation} {--dry-run : Afficher seulement l\'analyse sans nettoyer}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoyer les étudiants non assignés aux classes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("=== NETTOYAGE DES ÉTUDIANTS NON ASSIGNÉS ===");

        // 1. Identifier les étudiants non assignés
        $etudiantsNonAssignes = User::where('role', 'etudiant')
            ->whereNotExists(function($query) {
                $query->select(DB::raw(1))
                      ->from('classe_user')
                      ->whereRaw('classe_user.user_id = users.id');
            })
            ->get();

        $this->info("\n📊 ANALYSE:");
        $this->line("Total étudiants non assignés: " . $etudiantsNonAssignes->count());

        if ($etudiantsNonAssignes->count() == 0) {
            $this->info("✅ Aucun étudiant non assigné trouvé.");
            return 0;
        }

        // 2. Afficher quelques exemples
        $this->info("\n📋 EXEMPLES D'ÉTUDIANTS NON ASSIGNÉS:");
        foreach ($etudiantsNonAssignes->take(10) as $etudiant) {
            $this->line("- {$etudiant->prenom} {$etudiant->nom} ({$etudiant->email}) - ID: {$etudiant->id}");
        }

        if ($etudiantsNonAssignes->count() > 10) {
            $this->line("... et " . ($etudiantsNonAssignes->count() - 10) . " autres");
        }

        // 3. Vérifier les présences et justifications liées
        $this->info("\n🔍 VÉRIFICATION DES DONNÉES LIÉES:");

        $presencesCount = DB::table('presences')
            ->whereIn('etudiant_id', $etudiantsNonAssignes->pluck('id'))
            ->count();

        $justificationsCount = DB::table('justifications')
            ->whereIn('presence_id', function($query) use ($etudiantsNonAssignes) {
                $query->select('id')
                      ->from('presences')
                      ->whereIn('etudiant_id', $etudiantsNonAssignes->pluck('id'));
            })
            ->count();

        $this->line("Présences liées: {$presencesCount}");
        $this->line("Justifications liées: {$justificationsCount}");

        if ($this->option('dry-run')) {
            $this->info("\n=== MODE DRY-RUN ===");
            $this->info("Aucune suppression effectuée. Utilisez --force pour procéder au nettoyage.");
            return 0;
        }

        // 4. Demander confirmation
        if (!$this->option('force')) {
            $this->warn("\n⚠️  ATTENTION: Cette opération va supprimer définitivement {$etudiantsNonAssignes->count()} étudiants non assignés.");

            if ($presencesCount > 0 || $justificationsCount > 0) {
                $this->warn("⚠️  ATTENTION: {$presencesCount} présences et {$justificationsCount} justifications seront également supprimées.");
            }

            if (!$this->confirm("Voulez-vous procéder au nettoyage ?")) {
                $this->info("Opération annulée.");
                return 0;
            }
        }

        // 5. Procéder au nettoyage
        $this->info("\n=== NETTOYAGE EN COURS ===");

        // Supprimer les justifications d'abord
        if ($justificationsCount > 0) {
            $this->line("Suppression des justifications...");
            DB::table('justifications')
                ->whereIn('presence_id', function($query) use ($etudiantsNonAssignes) {
                    $query->select('id')
                          ->from('presences')
                          ->whereIn('etudiant_id', $etudiantsNonAssignes->pluck('id'));
                })
                ->delete();
            $this->line("✅ {$justificationsCount} justifications supprimées");
        }

        // Supprimer les présences
        if ($presencesCount > 0) {
            $this->line("Suppression des présences...");
            DB::table('presences')
                ->whereIn('etudiant_id', $etudiantsNonAssignes->pluck('id'))
                ->delete();
            $this->line("✅ {$presencesCount} présences supprimées");
        }

        // Supprimer les étudiants
        $this->line("Suppression des étudiants non assignés...");
        $deletedCount = $etudiantsNonAssignes->count();
        $etudiantsNonAssignes->each(function($etudiant) {
            $etudiant->delete();
        });
        $this->line("✅ {$deletedCount} étudiants supprimés");

        // 6. Vérification finale
        $this->info("\n=== VÉRIFICATION FINALE ===");
        $totalEtudiants = User::where('role', 'etudiant')->count();
        $this->line("Total étudiants restants: {$totalEtudiants}");

        $this->info("\n✅ Nettoyage terminé avec succès !");
        $this->info("📊 RÉSUMÉ:");
        $this->line("- Étudiants supprimés: {$deletedCount}");
        $this->line("- Présences supprimées: {$presencesCount}");
        $this->line("- Justifications supprimées: {$justificationsCount}");

        return 0;
    }
}
