<?php

namespace App\Services;

use App\Models\Classe;
use App\Models\Seance;

use App\Models\EmploiDuTemps;
use Carbon\Carbon;

class EmploiService
{
    public function getEmploisParClasse($semaineDebut = null, $semaineFin = null)
    {
        $classes = Classe::orderBy('nom')->get();

        $emploisParClasse = [];
        $historiquesParClasse = [];
        $nbSeancesParJour = []; // <-- Ajout

        foreach ($classes as $classe) {
            // Récupérer les emplois de la semaine
            $emplois = EmploiDuTemps::with(['module', 'enseignant'])
                ->where('classe_id', $classe->id)
                ->when($semaineDebut && $semaineFin, function ($query) use ($semaineDebut, $semaineFin) {
                    return $query->whereBetween('date_semaine', [$semaineDebut, $semaineFin]);
                })
                ->get()
                ->groupBy('jour_semaine'); // Regroupe par jour

            $emploisParClasse[$classe->id] = [
                'classe' => $classe,
                'emplois' => $emplois
            ];

            // Historique des semaines passées
            $historiques = EmploiDuTemps::with(['module', 'enseignant'])
                ->where('classe_id', $classe->id)
                ->orderBy('date_semaine', 'desc')
                ->get()
                ->groupBy(function($item) {
                    $start = Carbon::parse($item->date_semaine)->startOfWeek();
                    $end = Carbon::parse($item->date_semaine)->endOfWeek();
                    return $start->format('Y-m-d') . '|' . $end->format('Y-m-d');
                });

            $historiquesParClasse[$classe->id] = $historiques;
        }

        // Calculer le nombre de séances par jour pour la semaine actuelle
        if ($semaineDebut && $semaineFin) {
            $joursSemaine = ['lundi','mardi','mercredi','jeudi','vendredi'];
            foreach ($joursSemaine as $jour) {
                $jourMapping = [
                    'lundi' => 1,
                    'mardi' => 2,
                    'mercredi' => 3,
                    'jeudi' => 4,
                    'vendredi' => 5
                ];
                $jourNum = $jourMapping[$jour];
                $dateJour = Carbon::parse($semaineDebut)->addDays($jourNum - 1);

                $nbSeances = Seance::where('date_debut', '>=', $dateJour->startOfDay())
                    ->where('date_debut', '<', $dateJour->endOfDay())
                    ->count();

                $nbSeancesParJour[$jour] = $nbSeances;
            }
        }

        return [
            'classes' => $classes,
            'emploisParClasse' => $emploisParClasse,
            'historiquesParClasse' => $historiquesParClasse,
            'nbSeancesParJour' => $nbSeancesParJour, // <-- On retourne ça
        ];
    }

    public function getSemaineActuelle()
    {
        $aujourdhui = Carbon::now();
        $debutSemaine = $aujourdhui->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
        $finSemaine = $aujourdhui->endOfWeek(Carbon::FRIDAY)->format('Y-m-d');

        return [$debutSemaine, $finSemaine];
    }
}
