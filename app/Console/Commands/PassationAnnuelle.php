<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Classe;
use App\Models\EmploiDuTemps;
use App\Models\Seance;
use App\Models\Presence;
use App\Models\AnneeScolaire;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PassationAnnuelle extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'annee:passation {--annee= : Année scolaire de passation} {--dry-run : Simuler sans effectuer les changements} {--archive : Archiver les données de l\'année précédente}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Gérer la passation annuelle complète : promotions, archivage, nouvelle année';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $annee = $this->option('annee') ?? Carbon::now()->year;
        $dryRun = $this->option('dry-run');
        $archive = $this->option('archive');

        $this->info("🔄 Passation Annuelle - Année {$annee}");
        if ($dryRun) {
            $this->warn("⚠️  Mode simulation activé - Aucun changement ne sera effectué");
        }
        $this->newLine();

        // 1. Créer la nouvelle année scolaire
        $this->creerNouvelleAnneeScolaire($annee, $dryRun);

        // 2. Promouvoir les étudiants
        $this->promouvoirEtudiants($annee, $dryRun);

        // 3. Archiver les données (optionnel)
        if ($archive) {
            $this->archiverDonneesAnneePrecedente($annee - 1, $dryRun);
        }

        // 4. Réinitialiser les emplois du temps pour la nouvelle année
        $this->reinitialiserEmploisDuTemps($annee, $dryRun);

        $this->info("✅ Passation annuelle terminée avec succès!");
    }

    /**
     * Créer une nouvelle année scolaire
     */
    private function creerNouvelleAnneeScolaire($annee, $dryRun)
    {
        $this->info("📅 Création de l'année scolaire {$annee}-" . ($annee + 1));

        $nomAnnee = "{$annee}-" . ($annee + 1);
        $anneeScolaire = AnneeScolaire::where('nom', $nomAnnee)->first();

        if (!$anneeScolaire) {
            if (!$dryRun) {
                AnneeScolaire::create([
                    'nom' => $nomAnnee,
                    'date_debut' => Carbon::create($annee, 9, 1), // 1er septembre
                    'date_fin' => Carbon::create($annee + 1, 6, 30), // 30 juin
                    'est_actif' => true
                ]);
            }
            $this->line("   ✅ Nouvelle année scolaire créée");
        } else {
            $this->line("   ℹ️  Année scolaire {$nomAnnee} existe déjà");
        }
    }

    /**
     * Promouvoir les étudiants
     */
    private function promouvoirEtudiants($annee, $dryRun)
    {
        $this->info("👥 Promotion des étudiants vers l'année {$annee}");

        $classes = Classe::all();
        $promotions = 0;
        $diplomes = 0;

        foreach ($classes as $classe) {
            $niveau = $this->extraireNiveau($classe->nom);

            if (!$niveau || !in_array($niveau, ['B1', 'B2', 'B3'])) {
                continue;
            }

            $nouveauNiveau = $niveau === 'B1' ? 'B2' : ($niveau === 'B2' ? 'B3' : 'DIPLOME');
            $etudiants = $classe->users()->where('role', 'etudiant')->get();

            foreach ($etudiants as $etudiant) {
                if ($nouveauNiveau === 'DIPLOME') {
                    // L'étudiant devient diplômé
                    if (!$dryRun) {
                        $etudiant->classes()->detach();
                        $etudiant->update([
                            'statut_promotion' => 'diplome',
                            'annee_promotion' => $annee,
                            'date_diplome' => now(),
                            'est_actif' => false // Désactiver l'étudiant
                        ]);
                    }
                    $diplomes++;
                } else {
                    // L'étudiant passe en année supérieure
                    $nouvelleClasse = $this->trouverNouvelleClasse($classe->nom, $nouveauNiveau);

                    if ($nouvelleClasse && !$dryRun) {
                        $etudiant->classes()->detach($classe->id);
                        $etudiant->classes()->attach($nouvelleClasse->id, [
                            'annee_scolaire_id' => $this->getAnneeScolaireId($annee),
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);

                        $etudiant->update([
                            'statut_promotion' => 'promu',
                            'annee_promotion' => $annee,
                            'ancienne_classe' => $classe->nom,
                            'nouvelle_classe' => $nouvelleClasse->nom
                        ]);
                    }
                    $promotions++;
                }
            }
        }

        $this->line("   ✅ {$promotions} promotions effectuées");
        $this->line("   🎓 {$diplomes} diplômés");
    }

    /**
     * Archiver les données de l'année précédente
     */
    private function archiverDonneesAnneePrecedente($anneePrecedente, $dryRun)
    {
        $this->info("📦 Archivage des données de l'année {$anneePrecedente}");

        // Archiver les emplois du temps
        $emploisArchives = EmploiDuTemps::where('annee_scolaire_id', $this->getAnneeScolaireId($anneePrecedente))
            ->update(['est_archive' => true]);

        // Archiver les séances
        $seancesArchivees = Seance::whereYear('date_debut', $anneePrecedente)
            ->update(['est_archive' => true]);

        // Archiver les présences
        $presencesArchivees = Presence::whereHas('seance', function($query) use ($anneePrecedente) {
            $query->whereYear('date_debut', $anneePrecedente);
        })->update(['est_archive' => true]);

        $this->line("   📋 {$emploisArchives} emplois du temps archivés");
        $this->line("   📚 {$seancesArchivees} séances archivées");
        $this->line("   ✅ {$presencesArchivees} présences archivées");
    }

    /**
     * Réinitialiser les emplois du temps pour la nouvelle année
     */
    private function reinitialiserEmploisDuTemps($annee, $dryRun)
    {
        $this->info("🔄 Réinitialisation des emplois du temps pour {$annee}");

        // Désactiver les emplois du temps de l'année précédente
        $emploisDesactives = EmploiDuTemps::where('est_actif', true)
            ->update(['est_actif' => false]);

        // Créer de nouveaux emplois du temps vides pour la nouvelle année
        $classes = Classe::all();
        $nouveauxEmplois = 0;

        foreach ($classes as $classe) {
            // Créer un emploi du temps de base pour chaque classe
            if (!$dryRun) {
                EmploiDuTemps::create([
                    'classe_id' => $classe->id,
                    'module_id' => null, // À remplir manuellement
                    'enseignant_id' => null, // À assigner
                    'jour_semaine' => 'lundi',
                    'heure_debut' => '08:00:00',
                    'heure_fin' => '12:00:00',
                    'salle' => 'À définir',
                    'type' => 'presentiel',
                    'annee_scolaire_id' => $this->getAnneeScolaireId($annee),
                    'est_actif' => true,
                    'est_archive' => false,
                    'statut' => 'brouillon'
                ]);
                $nouveauxEmplois++;
            }
        }

        $this->line("   ⚠️  {$emploisDesactives} emplois du temps désactivés");
        $this->line("   ➕ {$nouveauxEmplois} nouveaux emplois du temps créés");
    }

    /**
     * Extraire le niveau d'une classe (B1, B2, B3)
     */
    private function extraireNiveau($nomClasse)
    {
        if (preg_match('/B(\d)/', $nomClasse, $matches)) {
            return 'B' . $matches[1];
        }
        return null;
    }

    /**
     * Trouver la nouvelle classe pour un niveau donné
     */
    private function trouverNouvelleClasse($ancienneClasse, $nouveauNiveau)
    {
        $nouvelleClasse = preg_replace('/B\d/', $nouveauNiveau, $ancienneClasse);
        return Classe::where('nom', $nouvelleClasse)->first();
    }

    /**
     * Obtenir l'ID de l'année scolaire
     */
    private function getAnneeScolaireId($annee)
    {
        $nomAnnee = "{$annee}-" . ($annee + 1);
        $anneeScolaire = AnneeScolaire::where('nom', $nomAnnee)->first();
        return $anneeScolaire ? $anneeScolaire->id : 1;
    }
}
