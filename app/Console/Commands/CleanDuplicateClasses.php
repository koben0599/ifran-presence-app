<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Classe;

class CleanDuplicateClasses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'classes:clean-duplicates {--force : Forcer le nettoyage sans confirmation} {--dry-run : Afficher seulement l\'analyse sans nettoyer}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoyer les doublons de classes dans la base de données';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== ANALYSE DES DOUBLONS DE CLASSES ===');

        // 1. Identifier les doublons
        $doublons = DB::select("
            SELECT nom, COUNT(*) as count
            FROM classes
            GROUP BY nom
            HAVING COUNT(*) > 1
        ");

        if (empty($doublons)) {
            $this->info('✅ Aucun doublon de classe trouvé.');
            return 0;
        }

        $this->warn('🔍 Doublons trouvés :');
        foreach ($doublons as $doublon) {
            $this->line("- {$doublon->nom} : {$doublon->count} occurrences");
        }

        $this->info('\n=== DÉTAILS DES DOUBLONS ===');

        // 2. Analyser chaque doublon en détail
        foreach ($doublons as $doublon) {
            $this->info("\n📋 Classe : {$doublon->nom}");
            $this->line(str_repeat('-', 50));

            $classes = Classe::where('nom', $doublon->nom)->orderBy('id')->get();

            foreach ($classes as $index => $classe) {
                $etudiantsCount = $classe->etudiants()->count();
                $seancesCount = $classe->seances()->count();
                $emploisCount = $classe->emploisDuTemps()->count();

                $this->line("ID: {$classe->id} | " .
                           "Créé: {$classe->created_at} | " .
                           "Étudiants: {$etudiantsCount} | " .
                           "Séances: {$seancesCount} | " .
                           "Emplois: {$emploisCount} | " .
                           "Année scolaire: " . ($classe->annee_scolaire_id ?? 'Non définie'));
            }
        }

        if ($this->option('dry-run')) {
            $this->info('\n=== MODE DRY-RUN ===');
            $this->info('Aucune modification effectuée. Utilisez --force pour procéder au nettoyage.');
            return 0;
        }

        $this->info('\n=== PLAN DE NETTOYAGE ===');
        $this->line('Pour chaque doublon, nous allons :');
        $this->line('1. Garder la classe avec le plus d\'activité (étudiants, séances, emplois)');
        $this->line('2. Transférer les données des autres vers la classe conservée');
        $this->line('3. Supprimer les doublons inutiles');

        if (!$this->option('force')) {
            if (!$this->confirm('Voulez-vous procéder au nettoyage ?')) {
                $this->info('Nettoyage annulé.');
                return 0;
            }
        }

        $this->info('\n=== NETTOYAGE EN COURS ===');

        $classesSupprimees = 0;
        $donneesTransferees = 0;

        // 3. Nettoyer les doublons
        foreach ($doublons as $doublon) {
            $this->info("\n🧹 Nettoyage de la classe : {$doublon->nom}");

            $classes = Classe::where('nom', $doublon->nom)->orderBy('id')->get();

            // Trouver la classe à conserver (celle avec le plus d'activité)
            $classeAConserver = null;
            $maxActivite = -1;

            foreach ($classes as $classe) {
                $activite = $classe->etudiants()->count() +
                           $classe->seances()->count() +
                           $classe->emploisDuTemps()->count();

                if ($activite > $maxActivite) {
                    $maxActivite = $activite;
                    $classeAConserver = $classe;
                }
            }

            $this->info("✅ Classe conservée : ID {$classeAConserver->id} (activité: {$maxActivite})");

            // Transférer les données des autres classes vers celle conservée
            foreach ($classes as $classe) {
                if ($classe->id === $classeAConserver->id) {
                    continue; // Ignorer la classe conservée
                }

                $this->line("  🔄 Transfert des données de la classe ID {$classe->id}...");

                // Transférer les étudiants
                $etudiants = $classe->etudiants;
                foreach ($etudiants as $etudiant) {
                    // Vérifier si l'étudiant n'est pas déjà dans la classe conservée
                    $existe = DB::table('classe_user')
                        ->where('user_id', $etudiant->id)
                        ->where('classe_id', $classeAConserver->id)
                        ->exists();

                    if (!$existe) {
                        DB::table('classe_user')->insert([
                            'user_id' => $etudiant->id,
                            'classe_id' => $classeAConserver->id,
                            'annee_scolaire_id' => $classe->annee_scolaire_id,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                        $donneesTransferees++;
                    }
                }

                // Transférer les séances
                $seancesTransferees = DB::table('seances')
                    ->where('classe_id', $classe->id)
                    ->update(['classe_id' => $classeAConserver->id]);
                $donneesTransferees += $seancesTransferees;

                // Transférer les emplois du temps
                $emploisTransferees = DB::table('emploi_du_temps')
                    ->where('classe_id', $classe->id)
                    ->update(['classe_id' => $classeAConserver->id]);
                $donneesTransferees += $emploisTransferees;

                // Supprimer les relations classe_user de l'ancienne classe
                DB::table('classe_user')
                    ->where('classe_id', $classe->id)
                    ->delete();

                // Supprimer la classe doublon
                $classe->delete();
                $classesSupprimees++;

                $this->info("  ✅ Classe ID {$classe->id} supprimée");
            }
        }

        $this->info('\n=== VÉRIFICATION FINALE ===');

        // Vérifier qu'il n'y a plus de doublons
        $doublonsRestants = DB::select("
            SELECT nom, COUNT(*) as count
            FROM classes
            GROUP BY nom
            HAVING COUNT(*) > 1
        ");

        if (empty($doublonsRestants)) {
            $this->info('✅ Aucun doublon restant. Nettoyage terminé avec succès !');
        } else {
            $this->warn('⚠️  Il reste encore des doublons :');
            foreach ($doublonsRestants as $doublon) {
                $this->line("- {$doublon->nom} : {$doublon->count} occurrences");
            }
        }

        $this->info('\n=== STATISTIQUES FINALES ===');
        $totalClasses = Classe::count();
        $this->line("Nombre total de classes : {$totalClasses}");

        $classesAvecEtudiants = Classe::whereHas('etudiants')->count();
        $this->line("Classes avec étudiants : {$classesAvecEtudiants}");

        $classesAvecSeances = Classe::whereHas('seances')->count();
        $this->line("Classes avec séances : {$classesAvecSeances}");

        $this->info("\n📊 Résumé du nettoyage :");
        $this->line("- Classes supprimées : {$classesSupprimees}");
        $this->line("- Données transférées : {$donneesTransferees}");

        $this->info('\nNettoyage terminé !');
        return 0;
    }
}
