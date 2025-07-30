<?php

namespace App\Services;

use App\Models\EmploiDuTemps;
use App\Models\Seance;
use Carbon\Carbon;

class SeanceGenerationService
{
    /**
     * Génère les séances pour un emploi du temps donné
     */
    public function genererSeancesPourEmploi(EmploiDuTemps $emploi, $semaine = null)
    {
        if (!$emploi->est_actif) {
            return collect();
        }

        $dateSemaine = $semaine ? Carbon::parse($semaine) : Carbon::now();
        $debutSemaine = $dateSemaine->copy()->startOfWeek(1); // Lundi
        $finSemaine = $dateSemaine->copy()->endOfWeek(5); // Vendredi

        // VÉRIFICATION IMPORTANTE : Vérifier si l'emploi du temps est applicable à cette semaine
        $emploiDebut = Carbon::parse($emploi->date_debut_semaine);
        $emploiFin = Carbon::parse($emploi->date_fin_semaine);

        // L'emploi est applicable si la semaine sélectionnée est dans la période de l'emploi du temps
        if (!($debutSemaine >= $emploiDebut && $debutSemaine <= $emploiFin)) {
            return collect(); // Emploi non applicable à cette semaine
        }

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
                return collect();
        }

        // Vérifier si la séance existe déjà
        $seanceExistante = Seance::where('classe_id', $emploi->classe_id)
            ->where('module_id', $emploi->module_id)
            ->where('enseignant_id', $emploi->enseignant_id)
            ->whereDate('date_debut', $dateSeance->format('Y-m-d'))
            ->whereTime('date_debut', $emploi->heure_debut)
            ->first();

        if ($seanceExistante) {
            return collect([$seanceExistante]);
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

        return collect([$seance]);
    }

    /**
     * Génère toutes les séances pour la semaine courante
     */
    public function genererSeancesSemaine($semaine = null)
    {
        $dateSemaine = $semaine ? Carbon::parse($semaine) : Carbon::now();
        $debutSemaine = $dateSemaine->copy()->startOfWeek(1);
        $finSemaine = $dateSemaine->copy()->endOfWeek(5);

        // MODIFICATION : Récupérer TOUS les emplois du temps actifs ET publiés
        // Peu importe leur date de semaine, pour conserver les cours assignés par les coordinateurs
        $emplois = EmploiDuTemps::with(['classe', 'module', 'enseignant'])
            ->where('est_actif', true)
            ->where('est_publie', true)
            ->get();

        $seancesCreees = collect();

        foreach ($emplois as $emploi) {
            $seances = $this->genererSeancesPourEmploi($emploi, $semaine);
            $seancesCreees = $seancesCreees->merge($seances);
        }

        return $seancesCreees;
    }

    /**
     * Génère les séances pour une classe spécifique
     */
    public function genererSeancesPourClasse($classeId, $semaine = null)
    {
        // MODIFICATION : Récupérer TOUS les emplois du temps actifs ET publiés pour cette classe
        // Peu importe leur date de semaine, pour conserver les cours assignés par les coordinateurs
        $emplois = EmploiDuTemps::with(['classe', 'module', 'enseignant'])
            ->where('classe_id', $classeId)
            ->where('est_actif', true)
            ->where('est_publie', true)
            ->get();

        $seancesCreees = collect();

        foreach ($emplois as $emploi) {
            $seances = $this->genererSeancesPourEmploi($emploi, $semaine);
            $seancesCreees = $seancesCreees->merge($seances);
        }

        return $seancesCreees;
    }
}
