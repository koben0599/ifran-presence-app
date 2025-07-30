<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EmploiDuTemps;
use App\Models\Seance;
use Carbon\Carbon;

class GenererSeancesFromEmploiDuTemps extends Command
{
    protected $signature = 'seances:generer {--classe_id= : ID de la classe spécifique} {--semaine= : Semaine spécifique (format: Y-m-d)}';
    protected $description = 'Génère les séances à partir des emplois du temps pour la semaine courante';

    public function handle()
    {
        $classeId = $this->option('classe_id');
        $semaine = $this->option('semaine');

        // Déterminer la semaine cible
        if ($semaine) {
            $dateSemaine = Carbon::parse($semaine);
        } else {
            $dateSemaine = Carbon::now();
        }

        $debutSemaine = $dateSemaine->copy()->startOfWeek(1); // Lundi
        $finSemaine = $dateSemaine->copy()->endOfWeek(5); // Vendredi

        $this->info("Génération des séances pour la semaine du {$debutSemaine->format('d/m/Y')} au {$finSemaine->format('d/m/Y')}");

        // Récupérer les emplois du temps
        $query = EmploiDuTemps::with(['classe', 'module', 'enseignant'])
            ->where('est_actif', true)
            ->where('est_publie', true); // MODIFICATION : Ajouter le filtre est_publie

        if ($classeId) {
            $query->where('classe_id', $classeId);
        }

        $emplois = $query->get();

        if ($emplois->isEmpty()) {
            $this->warn('Aucun emploi du temps actif trouvé.');
            return;
        }

        $seancesCreees = 0;
        $seancesExistentes = 0;

        foreach ($emplois as $emploi) {
            $this->info("Traitement de l'emploi: {$emploi->module->nom} - {$emploi->classe->nom} - {$emploi->type}");

            // Déterminer la date de la séance selon le jour de la semaine
            $jourSemaine = strtolower($emploi->jour_semaine);
            $dateSeance = $debutSemaine->copy();

            switch ($jourSemaine) {
                case 'lundi':
                    $dateSeance->addDays(0);
                    break;
                case 'mardi':
                    $dateSeance->addDays(1);
                    break;
                case 'mercredi':
                    $dateSeance->addDays(2);
                    break;
                case 'jeudi':
                    $dateSeance->addDays(3);
                    break;
                case 'vendredi':
                    $dateSeance->addDays(4);
                    break;
                default:
                    $this->warn("Jour de semaine non reconnu: {$emploi->jour_semaine}");
                    continue 2;
            }

            // Vérifier si la séance existe déjà
            $seanceExistante = Seance::where('classe_id', $emploi->classe_id)
                ->where('module_id', $emploi->module_id)
                ->where('enseignant_id', $emploi->enseignant_id)
                ->whereDate('date_debut', $dateSeance->format('Y-m-d'))
                ->whereTime('date_debut', $emploi->heure_debut)
                ->first();

            if ($seanceExistante) {
                $this->line("  ✓ Séance existante pour {$dateSeance->format('d/m/Y')} {$emploi->heure_debut}");
                $seancesExistentes++;
                continue;
            }

            // Créer la nouvelle séance
            $dateDebut = $dateSeance->copy()->setTimeFromTimeString($emploi->heure_debut);
            $dateFin = $dateSeance->copy()->setTimeFromTimeString($emploi->heure_fin);

            $seance = Seance::create([
                'classe_id' => $emploi->classe_id,
                'module_id' => $emploi->module_id,
                'enseignant_id' => $emploi->enseignant_id,
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'salle' => $emploi->salle,
                'type' => $emploi->type,
                'etat' => 'normale'
            ]);

            $this->line("  ✓ Séance créée pour {$dateSeance->format('d/m/Y')} {$emploi->heure_debut} - {$emploi->heure_fin}");
            $seancesCreees++;
        }

        $this->info("\nRésumé:");
        $this->info("- Séances créées: {$seancesCreees}");
        $this->info("- Séances existantes: {$seancesExistentes}");
        $this->info("- Total traité: " . ($seancesCreees + $seancesExistentes));
    }
}
