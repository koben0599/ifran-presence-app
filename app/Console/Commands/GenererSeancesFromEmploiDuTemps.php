<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EmploiDuTemps;
use App\Models\Seance;
use Carbon\Carbon;

class GenererSeancesFromEmploiDuTemps extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seances:generer-from-emploi {--semaine= : Date de la semaine (format: Y-m-d)} {--force : Forcer la régénération}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Génère les séances à partir des emplois du temps publiés';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dateSemaine = $this->option('semaine') ? Carbon::parse($this->option('semaine')) : Carbon::now();
        $force = $this->option('force');
        
        $debutSemaine = $dateSemaine->copy()->startOfWeek(Carbon::MONDAY);
        $finSemaine = $dateSemaine->copy()->endOfWeek(Carbon::FRIDAY);
        
        $this->info("Génération des séances pour la semaine du {$debutSemaine->format('d/m/Y')} au {$finSemaine->format('d/m/Y')}");
        
        // Récupérer tous les emplois du temps publiés pour cette semaine
        $emploisDuTemps = EmploiDuTemps::with(['module', 'classe', 'enseignant'])
            ->where('est_publie', true)
            ->where('est_actif', true)
            ->where('date_debut_semaine', '<=', $finSemaine)
            ->where('date_fin_semaine', '>=', $debutSemaine)
            ->get();
        
        if ($emploisDuTemps->isEmpty()) {
            $this->warn('Aucun emploi du temps publié trouvé pour cette semaine.');
            return 0;
        }
        
        $this->info("Trouvé {$emploisDuTemps->count()} emploi(s) du temps à traiter.");
        
        $seancesCreees = 0;
        $seancesExistant = 0;
        
        foreach ($emploisDuTemps as $emploi) {
            // Calculer la date du cours selon le jour de la semaine
            $dateCours = $debutSemaine->copy();
            switch ($emploi->jour_semaine) {
                case 'lundi':
                    $dateCours->addDays(0);
                    break;
                case 'mardi':
                    $dateCours->addDays(1);
                    break;
                case 'mercredi':
                    $dateCours->addDays(2);
                    break;
                case 'jeudi':
                    $dateCours->addDays(3);
                    break;
                case 'vendredi':
                    $dateCours->addDays(4);
                    break;
                default:
                    continue 2; // Passer au suivant si jour invalide
            }
            
            // Vérifier si une séance existe déjà pour cette combinaison
            $seanceExistante = Seance::where('module_id', $emploi->module_id)
                ->where('classe_id', $emploi->classe_id)
                ->where('enseignant_id', $emploi->enseignant_id)
                ->where('date_debut', $dateCours->format('Y-m-d') . ' ' . $emploi->heure_debut)
                ->first();
            
            if ($seanceExistante && !$force) {
                $seancesExistant++;
                $this->line("Séance existante pour {$emploi->module->nom} - {$emploi->classe->nom} le {$dateCours->format('d/m/Y')} à {$emploi->heure_debut}");
                continue;
            }
            
            // Créer la séance
            $dateDebut = Carbon::parse($dateCours->format('Y-m-d') . ' ' . $emploi->heure_debut);
            $dateFin = Carbon::parse($dateCours->format('Y-m-d') . ' ' . $emploi->heure_fin);
            
            $seanceData = [
                'module_id' => $emploi->module_id,
                'classe_id' => $emploi->classe_id,
                'enseignant_id' => $emploi->enseignant_id,
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'type' => $emploi->type,
                'salle' => $emploi->salle,
                'statut' => 'planifie',
                'emploi_du_temps_id' => $emploi->id,
            ];
            
            if ($seanceExistante && $force) {
                $seanceExistante->update($seanceData);
                $this->line("Séance mise à jour pour {$emploi->module->nom} - {$emploi->classe->nom} le {$dateCours->format('d/m/Y')} à {$emploi->heure_debut}");
            } else {
                Seance::create($seanceData);
                $this->line("Séance créée pour {$emploi->module->nom} - {$emploi->classe->nom} le {$dateCours->format('d/m/Y')} à {$emploi->heure_debut}");
            }
            
            $seancesCreees++;
        }
        
        $this->info("Génération terminée !");
        $this->info("- {$seancesCreees} séance(s) créée(s)/mise(s) à jour");
        $this->info("- {$seancesExistant} séance(s) existante(s) ignorée(s)");
        
        return 0;
    }
}
