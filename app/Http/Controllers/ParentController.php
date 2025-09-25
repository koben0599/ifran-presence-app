<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParentController extends Controller
{
    public function dashboard()
    {
        $parent = Auth::user();
        $enfants = $parent->enfants()->with([
            'presencesEtudiant.seance.module',
            'classes'
        ])->get();

        $stats = [];
        foreach ($enfants as $enfant) {
            $totalPresences = $enfant->presencesEtudiant()->count();
            $presents = $enfant->presencesEtudiant()->where('statut', 'present')->count();
            $absences = $enfant->presencesEtudiant()->where('statut', 'absent')->count();
            $absencesNonJustifiees = $enfant->presencesEtudiant()
                ->where('statut', 'absent')
                ->where(function($query) {
                    $query->whereDoesntHave('justification')
                          ->orWhereHas('justification', function($q) {
                              $q->where('statut', '!=', 'approuvee');
                          });
                })->count();

            $stats[$enfant->id] = [
                'total' => $totalPresences,
                'presents' => $presents,
                'absences' => $absences,
                'absences_non_justifiees' => $absencesNonJustifiees,
                'taux_presence' => $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 1) : 0
            ];
        }

        return view('parent.dashboard', compact('enfants', 'stats'));
    }

    public function enfants()
    {
        $enfants = auth()->user()->enfants()->with([
            'presencesEtudiant.seance.module',
            'classes'
        ])->get();
        return view('parent.enfants', compact('enfants'));
    }

    public function absencesEnfants()
    {
        $parent = Auth::user();
        $enfants = $parent->enfants()->with([
            'presencesEtudiant.seance.module',
            'presencesEtudiant.seance.enseignant',
            'presencesEtudiant.justification',
            'classes'
        ])->get();

        $absencesParEnfant = [];

        foreach ($enfants as $enfant) {
            // Récupérer toutes les absences de l'enfant
            $absences = $enfant->presencesEtudiant()
                ->where('statut', 'absent')
                ->with(['seance.module', 'seance.enseignant', 'justification'])
                ->orderBy('created_at', 'desc')
                ->get();

            // Organiser les absences par type de cours et statut de justification
            $absencesOrganisees = [
                'non_justifiees' => [
                    'presentiel' => collect(),
                    'elearning' => collect(),
                    'workshop' => collect()
                ],
                'justifiees' => [
                    'presentiel' => collect(),
                    'elearning' => collect(),
                    'workshop' => collect()
                ]
            ];

                        foreach ($absences as $absence) {
                // Déterminer le type de cours depuis la séance
                $typeCours = $absence->seance->type ?? 'presentiel';

                // Déterminer si l'absence est justifiée
                $estJustifiee = $absence->justification && $absence->justification->statut === 'approuvee';

                // Organiser dans la structure appropriée
                if ($estJustifiee) {
                    $absencesOrganisees['justifiees'][$typeCours]->push($absence);
                } else {
                    $absencesOrganisees['non_justifiees'][$typeCours]->push($absence);
                }
            }

            // Calculer les statistiques pour cet enfant
            $stats = [
                'total_absences' => $absences->count(),
                'absences_justifiees' => $absences->filter(function($absence) {
                    return $absence->justification && $absence->justification->statut === 'approuvee';
                })->count(),
                'absences_non_justifiees' => $absences->filter(function($absence) {
                    return !$absence->justification || $absence->justification->statut !== 'approuvee';
                })->count(),
                'par_type' => [
                    'presentiel' => $absences->filter(function($absence) {
                        return $absence->seance->type === 'presentiel';
                    })->count(),
                    'elearning' => $absences->filter(function($absence) {
                        return $absence->seance->type === 'elearning';
                    })->count(),
                    'workshop' => $absences->filter(function($absence) {
                        return $absence->seance->type === 'workshop';
                    })->count()
                ]
            ];

            $absencesParEnfant[$enfant->id] = [
                'enfant' => $enfant,
                'absencesOrganisees' => $absencesOrganisees,
                'stats' => $stats
            ];
        }

        // Calculer le total des absences pour tous les enfants
        $totalAbsencesAll = collect($absencesParEnfant)->sum(function($data) {
            return $data['stats']['total_absences'];
        });

        // Calculer le semestre et l'année scolaire
        $semestre = now()->month >= 9 ? '1' : '2';
        $anneeScolaire = now()->year . '/' . (now()->year + 1);

        return view('parent.absences', compact('absencesParEnfant', 'totalAbsencesAll', 'semestre', 'anneeScolaire'));
    }
}
