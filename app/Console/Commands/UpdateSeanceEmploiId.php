<?php

namespace App\Console\Commands;

use App\Models\EmploiDuTemps;
use App\Models\Seance;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class UpdateSeanceEmploiId extends Command
{
    protected $signature = 'seance:update-emploi-id';
    protected $description = 'Associe les séances à leurs emplois du temps correspondants';

    public function handle()
    {
        $seances = Seance::whereNull('emploi_id')->get();

        $this->info('Mise à jour des emploi_id pour ' . $seances->count() . ' séances.');

        foreach ($seances as $seance) {
            $dateDebut = Carbon::parse($seance->date_debut);
            $jourSemaine = strtolower($dateDebut->locale('fr')->isoFormat('dddd'));
            $lundi = $dateDebut->startOfWeek(Carbon::MONDAY);
            $vendredi = $lundi->copy()->addDays(4);

            // Chercher un emploi du temps correspondant
            $emploi = EmploiDuTemps::where([
                'enseignant_id' => $seance->enseignant_id,
                'classe_id' => $seance->classe_id,
                'module_id' => $seance->module_id,
                'jour_semaine' => $jourSemaine,
                'date_debut_semaine' => $lundi->toDateString(),
                'date_fin_semaine' => $vendredi->toDateString(),
            ])->first();

            if (!$emploi) {
                // Créer un nouvel emploi du temps si aucun n'existe
                $emploi = EmploiDuTemps::create([
                    'enseignant_id' => $seance->enseignant_id,
                    'classe_id' => $seance->classe_id,
                    'module_id' => $seance->module_id,
                    'jour_semaine' => $jourSemaine,
                    'heure_debut' => $dateDebut->format('H:i:s'),
                    'heure_fin' => Carbon::parse($seance->date_fin)->format('H:i:s'),
                    'type' => $seance->type,
                    'salle' => $seance->salle,
                    'date_debut_semaine' => $lundi->toDateString(),
                    'date_fin_semaine' => $vendredi->toDateString(),
                    'semaine_annee' => $lundi->weekOfYear,
                    'est_actif' => true,
                    'est_publie' => true,
                    'est_jour_ferie' => false,
                    'est_malentendu' => false,
                ]);

                Log::info('Nouvel emploi du temps créé', ['emploi_id' => $emploi->id, 'seance_id' => $seance->id]);
            }

            // Associer la séance à l'emploi
            $seance->emploi_id = $emploi->id;
            $seance->save();

            Log::info('Séance mise à jour', ['seance_id' => $seance->id, 'emploi_id' => $emploi->id]);
        }

        $this->info('Mise à jour terminée.');
    }
}
