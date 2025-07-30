<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Classe;
use App\Models\User;

class AnalyzeStudents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'students:analyze';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Analyser la situation des étudiants dans la base de données';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("=== ANALYSE DES ÉTUDIANTS ===");

        // 1. Compter le total d'étudiants
        $totalEtudiants = User::where('role', 'etudiant')->count();
        $this->info("\n📊 TOTAL ÉTUDIANTS: {$totalEtudiants}");

        // 2. Analyser par classe
        $this->info("\n📋 ÉTUDIANTS PAR CLASSE:");
        $classes = Classe::withCount('etudiants')->get();

        $totalParClasse = 0;
        foreach ($classes as $classe) {
            $this->line("- {$classe->nom}: {$classe->etudiants_count} étudiants");
            $totalParClasse += $classe->etudiants_count;
        }

        $this->info("\n📈 TOTAL PAR CLASSE: {$totalParClasse}");
        $this->warn("🔍 DIFFÉRENCE: " . ($totalEtudiants - $totalParClasse) . " étudiants non assignés");

        // 3. Vérifier les étudiants non assignés
        if ($totalEtudiants > $totalParClasse) {
            $this->warn("\n⚠️  ÉTUDIANTS NON ASSIGNÉS:");
            $etudiantsNonAssignes = User::where('role', 'etudiant')
                ->whereNotExists(function($query) {
                    $query->select(DB::raw(1))
                          ->from('classe_user')
                          ->whereRaw('classe_user.user_id = users.id');
                })
                ->get();

            $this->line("Nombre d'étudiants non assignés: " . $etudiantsNonAssignes->count());

            if ($etudiantsNonAssignes->count() > 0) {
                $this->line("Premiers 10 étudiants non assignés:");
                foreach ($etudiantsNonAssignes->take(10) as $etudiant) {
                    $this->line("  - {$etudiant->prenom} {$etudiant->nom} ({$etudiant->email})");
                }
            }
        }

        // 4. Vérifier les doublons dans classe_user
        $this->info("\n🔍 VÉRIFICATION DES DOUBLONS:");
        $doublons = DB::table('classe_user')
            ->select('user_id', DB::raw('COUNT(*) as count'))
            ->groupBy('user_id')
            ->having('count', '>', 1)
            ->get();

        $this->line("Étudiants avec plusieurs classes: " . $doublons->count());

        if ($doublons->count() > 0) {
            $this->line("Premiers 5 doublons:");
            foreach ($doublons->take(5) as $doublon) {
                $etudiant = User::find($doublon->user_id);
                $classes = DB::table('classe_user')
                    ->join('classes', 'classe_user.classe_id', '=', 'classes.id')
                    ->where('classe_user.user_id', $doublon->user_id)
                    ->pluck('classes.nom');

                $this->line("  - {$etudiant->prenom} {$etudiant->nom}: {$doublon->count} classes (" . $classes->implode(', ') . ")");
            }
        }

        // 5. Statistiques détaillées
        $this->info("\n📊 STATISTIQUES DÉTAILLÉES:");
        $this->line("- Nombre de classes: " . $classes->count());
        $this->line("- Moyenne d'étudiants par classe: " . round($totalParClasse / $classes->count(), 2));
        $this->line("- Classe avec le plus d'étudiants: " . $classes->sortByDesc('etudiants_count')->first()->nom . " (" . $classes->sortByDesc('etudiants_count')->first()->etudiants_count . ")");
        $this->line("- Classe avec le moins d'étudiants: " . $classes->sortBy('etudiants_count')->first()->nom . " (" . $classes->sortBy('etudiants_count')->first()->etudiants_count . ")");

        $this->info("\n✅ Analyse terminée.");
        return 0;
    }
}
