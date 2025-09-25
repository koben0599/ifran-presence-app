<?php

namespace App\Services;

use App\Models\User;
use App\Models\Classe;
use App\Models\AnneeScolaire;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PromotionService
{
    /**
     * Récupérer les promotions pour une année donnée
     */
    public function getPromotions($annee = null)
    {
        if (!$annee) {
            $annee = Carbon::now()->year;
        }

        $classes = Classe::with(['users' => function($query) {
            $query->where('role', 'etudiant');
        }])->get();

        $promotions = [];
        $diplomes = [];

        foreach ($classes as $classe) {
            $niveau = $this->extraireNiveau($classe->nom);

            if ($niveau && in_array($niveau, ['B1', 'B2', 'B3'])) {
                $nouveauNiveau = $niveau === 'B1' ? 'B2' : ($niveau === 'B2' ? 'B3' : 'DIPLOME');

                $etudiants = $classe->users;

                if ($nouveauNiveau === 'DIPLOME') {
                    $diplomes[] = [
                        'classe' => $classe,
                        'etudiants' => $etudiants,
                        'niveau' => $niveau
                    ];
                } else {
                    $nouvelleClasse = $this->trouverNouvelleClasse($classe->nom, $nouveauNiveau);

                    if ($nouvelleClasse) {
                        $promotions[] = [
                            'classe_actuelle' => $classe,
                            'classe_destination' => $nouvelleClasse,
                            'etudiants' => $etudiants,
                            'niveau_actuel' => $niveau,
                            'niveau_destination' => $nouveauNiveau
                        ];
                    }
                }
            }
        }

        return [
            'promotions' => $promotions,
            'diplomes' => $diplomes
        ];
    }

    /**
     * Effectuer les promotions
     */
    public function effectuerPromotions($promotionsData, $annee)
    {
        DB::beginTransaction();

        try {
            $promotionsEffectuees = 0;
            $diplomesDelivres = 0;

            foreach ($promotionsData as $promotion) {
                $etudiant = User::find($promotion['etudiant_id']);
                $nouvelleClasse = Classe::find($promotion['nouvelle_classe_id']);

                if ($promotion['nouvelle_classe_id'] === 'DIPLOME') {
                    // L'étudiant devient diplômé
                    $etudiant->classes()->detach();
                    $etudiant->update([
                        'statut_promotion' => 'diplome',
                        'annee_promotion' => $annee,
                        'date_diplome' => now()
                    ]);
                    $diplomesDelivres++;
                } else {
                    // L'étudiant change de classe
                    $ancienneClasse = $etudiant->classes()->first();

                    if ($ancienneClasse) {
                        $etudiant->classes()->detach($ancienneClasse->id);
                    }

                    $etudiant->classes()->attach($nouvelleClasse->id, [
                        'annee_scolaire_id' => $this->getAnneeScolaireId($annee),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);

                    $etudiant->update([
                        'statut_promotion' => 'promu',
                        'annee_promotion' => $annee,
                        'ancienne_classe' => $ancienneClasse ? $ancienneClasse->nom : null,
                        'nouvelle_classe' => $nouvelleClasse->nom
                    ]);

                    $promotionsEffectuees++;
                }
            }

            DB::commit();

            return [
                'success' => true,
                'promotions' => $promotionsEffectuees,
                'diplomes' => $diplomesDelivres
            ];

        } catch (\Exception $e) {
            DB::rollback();
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Effectuer la passation annuelle
     */
    public function effectuerPassationAnnuelle($annee, $actions)
    {
        DB::beginTransaction();

        try {
            // 1. Créer la nouvelle année scolaire
            $this->creerAnneeScolaire($annee);

            // 2. Promouvoir les étudiants si demandé
            if ($actions['promotions'] ?? false) {
                $promotionsData = $this->getPromotions($annee);
                $this->effectuerPromotions($promotionsData['promotions'], $annee);
            }

            // 3. Archiver les données si demandé
            if ($actions['archivage'] ?? false) {
                $this->archiverDonneesAnnee($annee - 1);
            }

            // 4. Réinitialiser les emplois du temps si demandé
            if ($actions['reinitialisation'] ?? false) {
                $this->reinitialiserEmploisDuTemps($annee);
            }

            DB::commit();

            return ['success' => true];

        } catch (\Exception $e) {
            DB::rollback();
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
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

        if (!$anneeScolaire) {
            $anneeScolaire = AnneeScolaire::create([
                'nom' => $nomAnnee,
                'date_debut' => Carbon::create($annee, 9, 1),
                'date_fin' => Carbon::create($annee + 1, 6, 30),
                'est_actif' => true
            ]);
        }

        return $anneeScolaire->id;
    }

    /**
     * Créer une nouvelle année scolaire
     */
    private function creerAnneeScolaire($annee)
    {
        $nomAnnee = "{$annee}-" . ($annee + 1);
        $anneeScolaire = AnneeScolaire::where('nom', $nomAnnee)->first();

        if (!$anneeScolaire) {
            AnneeScolaire::create([
                'nom' => $nomAnnee,
                'date_debut' => Carbon::create($annee, 9, 1),
                'date_fin' => Carbon::create($annee + 1, 6, 30),
                'est_actif' => true
            ]);
        }
    }

    /**
     * Archiver les données d'une année
     */
    private function archiverDonneesAnnee($annee)
    {
        // Archiver les emplois du temps
        \App\Models\EmploiDuTemps::whereYear('created_at', $annee)
            ->update(['est_archive' => true]);

        // Archiver les séances
        \App\Models\Seance::whereYear('date_debut', $annee)
            ->update(['est_archive' => true]);

        // Archiver les présences
        \App\Models\Presence::whereHas('seance', function($query) use ($annee) {
            $query->whereYear('date_debut', $annee);
        })->update(['est_archive' => true]);
    }

    /**
     * Réinitialiser les emplois du temps pour une année
     */
    private function reinitialiserEmploisDuTemps($annee)
    {
        // Désactiver les emplois du temps actuels
        \App\Models\EmploiDuTemps::where('est_actif', true)
            ->update(['est_actif' => false]);

        // Créer de nouveaux emplois du temps vides
        $classes = Classe::all();
        $anneeScolaireId = $this->getAnneeScolaireId($annee);

        foreach ($classes as $classe) {
            \App\Models\EmploiDuTemps::create([
                'classe_id' => $classe->id,
                'module_id' => null,
                'enseignant_id' => null,
                'jour_semaine' => 'lundi',
                'heure_debut' => '08:00:00',
                'heure_fin' => '12:00:00',
                'salle' => 'À définir',
                'type' => 'presentiel',
                'annee_scolaire_id' => $anneeScolaireId,
                'est_actif' => true,
                'est_archive' => false,
                'statut' => 'brouillon'
            ]);
        }
    }
}
