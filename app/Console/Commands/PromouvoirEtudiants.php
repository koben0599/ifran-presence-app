<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Classe;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PromouvoirEtudiants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'etudiants:promouvoir {--annee= : Année scolaire de promotion} {--dry-run : Simuler sans effectuer les changements}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Promouvoir automatiquement les étudiants vers l\'année supérieure';

    /**
     * Mapping des promotions par niveau
     */
    protected $promotions = [
        'B1' => 'B2',
        'B2' => 'B3',
        'B3' => 'DIPLOME', // Fin de cursus
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $annee = $this->option('annee') ?? Carbon::now()->year;
        $dryRun = $this->option('dry-run');

        $this->info("🔄 Promotion des étudiants - Année {$annee}");
        if ($dryRun) {
            $this->warn("⚠️  Mode simulation activé - Aucun changement ne sera effectué");
        }
        $this->newLine();

        // Récupérer toutes les classes actuelles
        $classes = Classe::all();
        $this->info("📚 Classes trouvées: " . $classes->count());

        $promotions = [];
        $diplomes = [];

        foreach ($classes as $classe) {
            $niveau = $this->extraireNiveau($classe->nom);

            if (!$niveau || !isset($this->promotions[$niveau])) {
                $this->warn("⚠️  Classe {$classe->nom} - Niveau non géré pour la promotion");
                continue;
            }

            $nouveauNiveau = $this->promotions[$niveau];
            $this->info("📋 {$classe->nom} ({$niveau}) → {$nouveauNiveau}");

            // Récupérer les étudiants de cette classe
            $etudiants = $classe->users()->where('role', 'etudiant')->get();

            if ($etudiants->isEmpty()) {
                $this->warn("   Aucun étudiant dans cette classe");
                continue;
            }

            $this->info("   👥 {$etudiants->count()} étudiants à promouvoir");

            foreach ($etudiants as $etudiant) {
                if ($nouveauNiveau === 'DIPLOME') {
                    // L'étudiant termine son cursus
                    $diplomes[] = [
                        'etudiant' => $etudiant,
                        'ancienne_classe' => $classe,
                        'niveau' => $niveau
                    ];
                    $this->line("     🎓 {$etudiant->nom} {$etudiant->prenom} → Diplômé");
                } else {
                    // L'étudiant passe en année supérieure
                    $nouvelleClasse = $this->trouverNouvelleClasse($classe->nom, $nouveauNiveau);

                    if ($nouvelleClasse) {
                        $promotions[] = [
                            'etudiant' => $etudiant,
                            'ancienne_classe' => $classe,
                            'nouvelle_classe' => $nouvelleClasse,
                            'ancien_niveau' => $niveau,
                            'nouveau_niveau' => $nouveauNiveau
                        ];
                        $this->line("     ➡️  {$etudiant->nom} {$etudiant->prenom} → {$nouvelleClasse->nom}");
                    } else {
                        $this->error("     ❌ Impossible de trouver la classe {$nouveauNiveau} pour {$etudiant->nom}");
                    }
                }
            }
        }

        $this->newLine();
        $this->info("📊 Résumé:");
        $this->info("   Promotions: " . count($promotions));
        $this->info("   Diplômés: " . count($diplomes));

        if ($dryRun) {
            $this->warn("Simulation terminée - Aucun changement effectué");
            return;
        }

        if ($this->confirm('Voulez-vous procéder à la promotion ?')) {
            $this->effectuerPromotions($promotions, $diplomes, $annee);
        } else {
            $this->info("Promotion annulée");
        }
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
        // Remplacer B1 par B2, B2 par B3, etc.
        $nouvelleClasse = preg_replace('/B\d/', $nouveauNiveau, $ancienneClasse);

        return Classe::where('nom', $nouvelleClasse)->first();
    }

    /**
     * Effectuer les promotions en base de données
     */
    private function effectuerPromotions($promotions, $diplomes, $annee)
    {
        $this->info("🔄 Application des promotions...");

        DB::beginTransaction();

        try {
            // Promouvoir les étudiants
            foreach ($promotions as $promotion) {
                $etudiant = $promotion['etudiant'];
                $ancienneClasse = $promotion['ancienne_classe'];
                $nouvelleClasse = $promotion['nouvelle_classe'];

                // Détacher de l'ancienne classe
                $etudiant->classes()->detach($ancienneClasse->id);

                // Attacher à la nouvelle classe
                $etudiant->classes()->attach($nouvelleClasse->id, [
                    'annee_scolaire_id' => $this->getAnneeScolaireId($annee),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                // Mettre à jour le statut de l'étudiant
                $etudiant->update([
                    'statut_promotion' => 'promu',
                    'annee_promotion' => $annee,
                    'ancienne_classe' => $ancienneClasse->nom,
                    'nouvelle_classe' => $nouvelleClasse->nom
                ]);

                $this->line("✅ {$etudiant->nom} promu vers {$nouvelleClasse->nom}");
            }

            // Gérer les diplômés
            foreach ($diplomes as $diplome) {
                $etudiant = $diplome['etudiant'];
                $ancienneClasse = $diplome['ancienne_classe'];

                // Détacher de l'ancienne classe
                $etudiant->classes()->detach($ancienneClasse->id);

                // Marquer comme diplômé
                $etudiant->update([
                    'statut_promotion' => 'diplome',
                    'annee_promotion' => $annee,
                    'ancienne_classe' => $ancienneClasse->nom,
                    'nouvelle_classe' => 'DIPLOME',
                    'date_diplome' => now()
                ]);

                $this->line("🎓 {$etudiant->nom} diplômé");
            }

            DB::commit();
            $this->info("✅ Promotion terminée avec succès!");

        } catch (\Exception $e) {
            DB::rollback();
            $this->error("❌ Erreur lors de la promotion: " . $e->getMessage());
        }
    }

    /**
     * Obtenir l'ID de l'année scolaire
     */
    private function getAnneeScolaireId($annee)
    {
        // Logique pour récupérer ou créer l'année scolaire
        // À adapter selon votre modèle AnneeScolaire
        return 1; // Valeur par défaut
    }
}
