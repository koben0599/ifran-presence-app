<?php

namespace App\Services;

use App\Models\User;
use App\Models\Classe;
use App\Models\Seance;
use Illuminate\Support\Facades\DB;

class StatistiqueService
{
    /**
     * Récupérer les statistiques de présence par étudiant
     */
    public function getPresenceParEtudiant()
    {
        return User::where('role', 'etudiant')
            ->get()
            ->map(function($etudiant) {
                $total = $etudiant->presencesEtudiant()->count();
                $presents = $etudiant->presencesEtudiant()->whereIn('statut', ['present', 'justifie'])->count();
                $taux = $total > 0 ? round(($presents / $total) * 100, 1) : 0;
                return [
                    'nom' => $etudiant->prenom . ' ' . $etudiant->nom,
                    'taux' => $taux,
                ];
            });
    }

    /**
     * Récupérer les statistiques de présence par classe
     */
    public function getPresenceParClasse()
    {
        return Classe::with('etudiants.presencesEtudiant')->get()->map(function($classe) {
            $etudiants = $classe->etudiants;
            $total = $etudiants->sum(function($e) { return $e->presencesEtudiant->count(); });
            $presents = $etudiants->sum(function($e) { return $e->presencesEtudiant->whereIn('statut', ['present', 'justifie'])->count(); });
            $taux = $total > 0 ? round(($presents / $total) * 100, 1) : 0;
            return [
                'nom' => $classe->nom,
                'taux' => $taux,
            ];
        });
    }

    /**
     * Récupérer le volume de cours par type
     */
    public function getVolumeCours()
    {
        return Seance::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->get()
            ->map(function($row) {
                return [
                    'type' => $row->type,
                    'total' => $row->total,
                ];
            });
    }
}
