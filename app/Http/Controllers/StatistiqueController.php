<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Presence;
use App\Models\Seance;
use App\Models\Classe;
use Carbon\Carbon;

class StatistiqueController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->statistiquesAdmin();
        } elseif ($user->isCoordinateur()) {
            return $this->statistiquesCoordinateur();
        } elseif ($user->isEnseignant()) {
            return $this->statistiquesEnseignant();
        } elseif ($user->isEtudiant()) {
            return $this->statistiquesEtudiant();
        } elseif ($user->isParent()) {
            return $this->statistiquesParent();
        }

        return redirect('/');
    }

    public function statistiquesAvancees()
    {
        $user = Auth::user();

        if ($user->isEtudiant()) {
            return $this->statistiquesEtudiantAvancees();
        } elseif ($user->isParent()) {
            return $this->statistiquesParentAvancees();
        }

        return redirect('/');
    }

    private function statistiquesAdmin()
    {
        // Données pour le graphe de présence par étudiant
        $etudiants = User::where('role', 'etudiant')->get();
        $presenceParEtudiant = [];

        foreach ($etudiants as $etudiant) {
            $totalPresences = $etudiant->presencesEtudiant()->count();
            $presents = $etudiant->presencesEtudiant()->where('statut', 'present')->count();
            $taux = $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 1) : 0;

            $presenceParEtudiant[] = [
                'nom' => $etudiant->nom . ' ' . $etudiant->prenom,
                'taux' => $taux,
                'classe' => $etudiant->classe->nom ?? 'N/A'
            ];
        }

        // Trier par taux décroissant
        usort($presenceParEtudiant, function($a, $b) {
            return $b['taux'] <=> $a['taux'];
        });

        // Données pour le graphe de présence par classe
        $classes = Classe::all();
        $presenceParClasse = [];

        foreach ($classes as $classe) {
            $etudiantsClasse = $classe->etudiants;
            $totalTaux = 0;
            $count = 0;

            foreach ($etudiantsClasse as $etudiant) {
                $totalPresences = $etudiant->presencesEtudiant()->count();
                $presents = $etudiant->presencesEtudiant()->where('statut', 'present')->count();
                if ($totalPresences > 0) {
                    $totalTaux += ($presents / $totalPresences) * 100;
                    $count++;
                }
            }

            $presenceParClasse[] = [
                'classe' => $classe->nom,
                'taux' => $count > 0 ? round($totalTaux / $count, 1) : 0
            ];
        }

        // Données pour le graphe de volume de cours par type
        $seances = Seance::all();
        $volumeCours = [
            'presentiel' => 0,
            'e-learning' => 0,
            'workshop' => 0
        ];

        foreach ($seances as $seance) {
                            $type = $seance->type ?? 'presentiel';
            if (isset($volumeCours[$type])) {
                $volumeCours[$type]++;
            }
        }

        // Préparation des tableaux pour la vue (évite la logique dans Blade)
        $labelsEtudiants = array_column($presenceParEtudiant, 'nom');
        $dataEtudiants = array_column($presenceParEtudiant, 'taux');
        $bgColorsEtudiants = array_map(function ($item) {
            if ($item['taux'] >= 85) return 'rgba(34, 197, 94, 0.8)';
            if ($item['taux'] >= 70) return 'rgba(59, 130, 246, 0.8)';
            if ($item['taux'] >= 50) return 'rgba(245, 158, 11, 0.8)';
            return 'rgba(239, 68, 68, 0.8)';
        }, $presenceParEtudiant);
        $borderColorsEtudiants = array_map(function ($item) {
            if ($item['taux'] >= 85) return 'rgb(34, 197, 94)';
            if ($item['taux'] >= 70) return 'rgb(59, 130, 246)';
            if ($item['taux'] >= 50) return 'rgb(245, 158, 11)';
            return 'rgb(239, 68, 68)';
        }, $presenceParEtudiant);

        $labelsClasses = array_column($presenceParClasse, 'classe');
        $dataClasses = array_column($presenceParClasse, 'taux');

        // Uniformisation des clés de volume pour correspondre à la vue
        $volume = [
            'presentiel' => $volumeCours['presentiel'] ?? 0,
            'e-learning' => $volumeCours['e-learning'] ?? ($volumeCours['elearning'] ?? 0),
            'workshop' => $volumeCours['workshop'] ?? 0,
        ];

        return view('admin.statistiques', compact(
            'labelsEtudiants', 'dataEtudiants', 'bgColorsEtudiants', 'borderColorsEtudiants',
            'labelsClasses', 'dataClasses', 'volume'
        ));
    }

    private function statistiquesCoordinateur()
    {
        $coordinateur = Auth::user();

        // Récupérer les classes gérées par le coordinateur
        $classeIds = $coordinateur->classes()->pluck('classes.id');

        // Statistiques générales
        $stats = [
            'total_seances' => Seance::whereIn('classe_id', $classeIds)->count(),
            'seances_this_week' => Seance::whereIn('classe_id', $classeIds)
                ->whereBetween('date_debut', [now()->startOfWeek(), now()->endOfWeek()])
                ->count(),
            'taux_presence' => $this->calculerTauxPresenceCoordinateur($classeIds),
            'absences_non_justifiees' => Presence::where('statut', 'absent')
                ->whereHas('seance', function($query) use ($classeIds) {
                    $query->whereIn('classe_id', $classeIds);
                })->count()
        ];

        // Taux de présence par étudiant
        $etudiants = User::where('role', 'etudiant')
            ->whereHas('classes', function($query) use ($classeIds) {
                $query->whereIn('classes.id', $classeIds);
            })->get();

        $presencesParEtudiant = [];
        foreach ($etudiants as $etudiant) {
            $totalPresences = $etudiant->presencesEtudiant()
                ->whereHas('seance', function($query) use ($classeIds) {
                    $query->whereIn('classe_id', $classeIds);
                })->count();

            $presents = $etudiant->presencesEtudiant()
                ->where('statut', 'present')
                ->whereHas('seance', function($query) use ($classeIds) {
                    $query->whereIn('classe_id', $classeIds);
                })->count();

            $taux = $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 0;

            $presencesParEtudiant[] = [
                'nom' => $etudiant->nom . ' ' . $etudiant->prenom,
                'classe' => $etudiant->classe->nom ?? 'N/A',
                'taux' => $taux
            ];
        }

        // Taux de présence par classe
        $classes = Classe::whereIn('id', $classeIds)->get();
        $presencesParClasse = [];
        foreach ($classes as $classe) {
            $etudiantsClasse = $classe->etudiants;
            $totalTaux = 0;
            $count = 0;

            foreach ($etudiantsClasse as $etudiant) {
                $totalPresences = $etudiant->presencesEtudiant()
                    ->whereHas('seance', function($query) use ($classe) {
                        $query->where('classe_id', $classe->id);
                    })->count();

                $presents = $etudiant->presencesEtudiant()
                    ->where('statut', 'present')
                    ->whereHas('seance', function($query) use ($classe) {
                        $query->where('classe_id', $classe->id);
                    })->count();

                if ($totalPresences > 0) {
                    $totalTaux += ($presents / $totalPresences) * 100;
                    $count++;
                }
            }

            $presencesParClasse[] = [


                'classe' => $classe->nom,
                'taux' => $count > 0 ? round($totalTaux / $count, 2) : 0
            ];
        }

        // Volume de cours par type
        $volumeCours = [
            'presentiel' => Seance::whereIn('classe_id', $classeIds)->where('type', 'presentiel')->count(),
            'e-learning' => Seance::whereIn('classe_id', $classeIds)->where('type', 'elearning')->count(),
            'workshop' => Seance::whereIn('classe_id', $classeIds)->where('type', 'workshop')->count()
        ];

        // Préparation des données pour la vue (évite la logique dans Blade)
        $labelsEtudiants = array_column($presencesParEtudiant, 'nom');
        $dataEtudiants = array_column($presencesParEtudiant, 'taux');
        $bgColorsEtudiants = array_map(function ($item) {
            if ($item['taux'] >= 85) return 'rgba(34, 197, 94, 0.8)';
            if ($item['taux'] >= 70) return 'rgba(59, 130, 246, 0.8)';
            if ($item['taux'] >= 50) return 'rgba(245, 158, 11, 0.8)';
            return 'rgba(239, 68, 68, 0.8)';
        }, $presencesParEtudiant);
        $borderColorsEtudiants = array_map(function ($item) {
            if ($item['taux'] >= 85) return 'rgb(34, 197, 94)';
            if ($item['taux'] >= 70) return 'rgb(59, 130, 246)';
            if ($item['taux'] >= 50) return 'rgb(245, 158, 11)';
            return 'rgb(239, 68, 68)';
        }, $presencesParEtudiant);

        $labelsClasses = array_column($presencesParClasse, 'classe');
        $dataClasses = array_column($presencesParClasse, 'taux');

        $volume = [
            'presentiel' => $volumeCours['presentiel'] ?? 0,
            'e-learning' => $volumeCours['e-learning'] ?? ($volumeCours['elearning'] ?? 0),
            'workshop' => $volumeCours['workshop'] ?? 0,
        ];

        return view('coordinateur.statistiques', compact(
            'stats',
            'labelsEtudiants', 'dataEtudiants', 'bgColorsEtudiants', 'borderColorsEtudiants',
            'labelsClasses', 'dataClasses', 'volume'
        ));
    }

    private function statistiquesEnseignant()
    {
        $enseignant = Auth::user();

        // Statistiques de présence par classe
        $stats = [];
        $classes = $enseignant->seancesEnseignant()
            ->with('classe')
            ->get()
            ->pluck('classe.nom')
            ->unique();

        foreach ($classes as $classeNom) {
            $seancesClasse = $enseignant->seancesEnseignant()
                ->whereHas('classe', function($query) use ($classeNom) {
                    $query->where('nom', $classeNom);
                })
                ->pluck('id');

            $totalPresences = Presence::whereIn('seance_id', $seancesClasse)->count();
            $presents = Presence::whereIn('seance_id', $seancesClasse)
                ->where('statut', 'present')
                ->count();

            $taux = $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 0;

            $stats[$classeNom] = [
                'total' => $totalPresences,
                'present' => $presents,
                'taux' => $taux,
                'bg_class' => $taux >= 80 ? 'bg-green-500' : ($taux >= 60 ? 'bg-yellow-500' : 'bg-red-500'),
                'text_class' => $taux >= 80 ? 'text-green-600' : ($taux >= 60 ? 'text-yellow-600' : 'text-red-600')
            ];
        }

        // Données pour les graphiques
        $chartClasses = $classes->toArray();
        $chartData = array_map(function($stat) {
            return $stat['taux'];
        }, $stats);

        // Générer les couleurs
        $backgroundColors = array_map(function($taux) {
            if ($taux >= 80) return 'rgba(34, 197, 94, 0.8)';
            if ($taux >= 60) return 'rgba(245, 158, 11, 0.8)';
            return 'rgba(239, 68, 68, 0.8)';
        }, $chartData);

        $borderColors = array_map(function($taux) {
            if ($taux >= 80) return 'rgb(34, 197, 94)';
            if ($taux >= 60) return 'rgb(245, 158, 11)';
            return 'rgb(239, 68, 68)';
        }, $chartData);

        // Calculer les statistiques générales
        $tauxMoyen = count($stats) > 0 ? round(array_sum(array_column($stats, 'taux')) / count($stats), 2) : 0;
        $totalPresences = array_sum(array_column($stats, 'total'));
        $totalPresents = array_sum(array_column($stats, 'present'));

        return view('enseignant.statistiques', compact('stats', 'chartClasses', 'chartData', 'backgroundColors', 'borderColors', 'tauxMoyen', 'totalPresences', 'totalPresents'));
    }

    private function statistiquesEtudiant()
    {
        $etudiant = Auth::user();

        // Calcul du taux de présence global
        $totalPresences = $etudiant->presencesEtudiant()->count();
        $presents = $etudiant->presencesEtudiant()->where('statut', 'present')->count();
        $tauxGlobal = $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 100;

        // Calcul par module
        $statsModules = [];
        foreach ($etudiant->presencesEtudiant()->with('seance.module')->get() as $presence) {
            $moduleId = $presence->seance->module->id;
            if (!isset($statsModules[$moduleId])) {
                $statsModules[$moduleId] = [
                    'module' => $presence->seance->module->nom,
                    'total' => 0,
                    'present' => 0
                ];
            }

            $statsModules[$moduleId]['total']++;
            if ($presence->statut === 'present') {
                $statsModules[$moduleId]['present']++;
            }
        }

        // Calcul des notes d'assiduité
        foreach ($statsModules as &$module) {
            $module['taux'] = $module['total'] > 0 ? round(($module['present'] / $module['total']) * 100, 2) : 100;
            $module['note'] = $module['total'] > 0 ? round(($module['present'] / $module['total']) * 20, 2) : 20;
        }

        return view('etudiant.statistiques', compact('tauxGlobal', 'statsModules'));
    }

    private function statistiquesEtudiantAvancees()
    {
        $etudiant = Auth::user();

        // Statistiques par semaine
        $semaineActuelle = Carbon::now()->startOfWeek();
        $seancesSemaine = Seance::where('date_debut', '>=', $semaineActuelle)
            ->where('date_debut', '<=', $semaineActuelle->copy()->endOfWeek())
            ->get();

        $presenceSemaine = [];
        foreach ($seancesSemaine as $seance) {
            $presence = $etudiant->presencesEtudiant()
                ->where('seance_id', $seance->id)
                ->first();

            $presenceSemaine[] = [
                'date' => $seance->date_debut->format('d/m'),
                'module' => $seance->module->nom ?? 'N/A',
                'statut' => $presence ? $presence->statut : 'non_enregistre',
                'heure' => $seance->date_debut->format('H:i')
            ];
        }

        // Statistiques par trimestre
        $trimestres = $this->getTrimestres();
        $assiduiteTrimestre = [];

        foreach ($trimestres as $trimestre) {
            $totalPresences = $etudiant->presencesEtudiant()
                ->whereHas('seance', function($query) use ($trimestre) {
                    $query->whereBetween('date_debut', [$trimestre['debut'], $trimestre['fin']]);
                })->count();

            $presents = $etudiant->presencesEtudiant()
                ->where('statut', 'present')
                ->whereHas('seance', function($query) use ($trimestre) {
                    $query->whereBetween('date_debut', [$trimestre['debut'], $trimestre['fin']]);
                })->count();

            $taux = $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 100;

            $assiduiteTrimestre[] = [
                'trimestre' => $trimestre['nom'],
                'taux' => $taux
            ];
        }

        // Statistiques de la classe de l'étudiant
        $assiduiteClasseTrimestre = [];
        $classe = $etudiant->classes()->first();

        if ($classe) {
            foreach ($trimestres as $trimestre) {
                $etudiantsClasse = $classe->etudiants;
                $totalTaux = 0;
                $count = 0;

                foreach ($etudiantsClasse as $etudiantClasse) {
                    $totalPresences = $etudiantClasse->presencesEtudiant()
                        ->whereHas('seance', function($query) use ($trimestre) {
                            $query->whereBetween('date_debut', [$trimestre['debut'], $trimestre['fin']]);
                        })->count();

                    $presents = $etudiantClasse->presencesEtudiant()
                        ->where('statut', 'present')
                        ->whereHas('seance', function($query) use ($trimestre) {
                            $query->whereBetween('date_debut', [$trimestre['debut'], $trimestre['fin']]);
                        })->count();

                    if ($totalPresences > 0) {
                        $totalTaux += ($presents / $totalPresences) * 100;
                        $count++;
                    }
                }

                $assiduiteClasseTrimestre[] = [
                    'trimestre' => $trimestre['nom'],
                    'taux' => $count > 0 ? round($totalTaux / $count, 1) : 0
                ];
            }
        }

        return view('etudiant.statistiques-avancees', compact('presenceSemaine', 'assiduiteTrimestre', 'assiduiteClasseTrimestre'));
    }

    private function statistiquesParent()
    {
        $parent = Auth::user();
        $enfants = $parent->enfants;

        if ($enfants->isEmpty()) {
            return view('parent.statistiques', ['message' => 'Aucun enfant associé à votre compte']);
        }

        // Prendre le premier enfant pour l'exemple
        $etudiant = $enfants->first();

        // Même logique que pour l'étudiant
        $semaineActuelle = Carbon::now()->startOfWeek();
        $seancesSemaine = Seance::where('date_debut', '>=', $semaineActuelle)
            ->where('date_debut', '<=', $semaineActuelle->copy()->endOfWeek())
            ->get();

        $presenceSemaine = [];
        foreach ($seancesSemaine as $seance) {
            $presence = $etudiant->presencesEtudiant()
                ->where('seance_id', $seance->id)
                ->first();

            $presenceSemaine[] = [
                'date' => $seance->date_debut->format('d/m'),
                'module' => $seance->module->nom ?? 'N/A',
                'statut' => $presence ? $presence->statut : 'non_enregistre',
                'heure' => $seance->date_debut->format('H:i')
            ];
        }

        $trimestres = $this->getTrimestres();
        $assiduiteTrimestre = [];

        foreach ($trimestres as $trimestre) {
            $totalPresences = $etudiant->presencesEtudiant()
                ->whereHas('seance', function($query) use ($trimestre) {
                    $query->whereBetween('date_debut', [$trimestre['debut'], $trimestre['fin']]);
                })->count();

            $presents = $etudiant->presencesEtudiant()
                ->where('statut', 'present')
                ->whereHas('seance', function($query) use ($trimestre) {
                    $query->whereBetween('date_debut', [$trimestre['debut'], $trimestre['fin']]);
                })->count();

            $taux = $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 100;

            $assiduiteTrimestre[] = [
                'trimestre' => $trimestre['nom'],
                'taux' => $taux
            ];
        }

        // Statistiques de la classe de l'enfant
        $assiduiteClasseTrimestre = [];
        $classe = $etudiant->classe;

        if ($classe) {
            foreach ($trimestres as $trimestre) {
                $etudiantsClasse = $classe->etudiants;
                $totalTaux = 0;
                $count = 0;

                foreach ($etudiantsClasse as $etudiantClasse) {
                    $totalPresences = $etudiantClasse->presencesEtudiant()
                        ->whereHas('seance', function($query) use ($trimestre) {
                            $query->whereBetween('date_debut', [$trimestre['debut'], $trimestre['fin']]);
                        })->count();

                    $presents = $etudiantClasse->presencesEtudiant()
                        ->where('statut', 'present')
                        ->whereHas('seance', function($query) use ($trimestre) {
                            $query->whereBetween('date_debut', [$trimestre['debut'], $trimestre['fin']]);
                        })->count();

                    if ($totalPresences > 0) {
                        $totalTaux += ($presents / $totalPresences) * 100;
                        $count++;
                    }
                }

                $assiduiteClasseTrimestre[] = [
                    'trimestre' => $trimestre['nom'],
                    'taux' => $count > 0 ? round($totalTaux / $count, 1) : 0
                ];
            }
        }

        return view('parent.statistiques', compact('presenceSemaine', 'assiduiteTrimestre', 'assiduiteClasseTrimestre', 'etudiant'));
    }

    private function statistiquesParentAvancees()
    {
        $parent = Auth::user();
        $enfants = $parent->enfants;

        if ($enfants->isEmpty()) {
            return view('parent.statistiques', ['message' => 'Aucun enfant associé à votre compte']);
        }

        // Prendre le premier enfant pour l'exemple
        $etudiant = $enfants->first();

        // Même logique que pour l'étudiant
        $semaineActuelle = Carbon::now()->startOfWeek();
        $seancesSemaine = Seance::where('date_debut', '>=', $semaineActuelle)
            ->where('date_debut', '<=', $semaineActuelle->copy()->endOfWeek())
            ->get();

        $presenceSemaine = [];
        foreach ($seancesSemaine as $seance) {
            $presence = $etudiant->presencesEtudiant()
                ->where('seance_id', $seance->id)
                ->first();

            $presenceSemaine[] = [
                'date' => $seance->date_debut->format('d/m'),
                'module' => $seance->module->nom ?? 'N/A',
                'statut' => $presence ? $presence->statut : 'non_enregistre',
                'heure' => $seance->date_debut->format('H:i')
            ];
        }

        $trimestres = $this->getTrimestres();
        $assiduiteTrimestre = [];

        foreach ($trimestres as $trimestre) {
            $totalPresences = $etudiant->presencesEtudiant()
                ->whereHas('seance', function($query) use ($trimestre) {
                    $query->whereBetween('date_debut', [$trimestre['debut'], $trimestre['fin']]);
                })->count();

            $presents = $etudiant->presencesEtudiant()
                ->where('statut', 'present')
                ->whereHas('seance', function($query) use ($trimestre) {
                    $query->whereBetween('date_debut', [$trimestre['debut'], $trimestre['fin']]);
                })->count();

            $taux = $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 100;

            $assiduiteTrimestre[] = [
                'trimestre' => $trimestre['nom'],
                'taux' => $taux
            ];
        }

        // Statistiques de la classe de l'enfant
        $assiduiteClasseTrimestre = [];
        $classe = $etudiant->classe;

        if ($classe) {
            foreach ($trimestres as $trimestre) {
                $etudiantsClasse = $classe->etudiants;
                $totalTaux = 0;
                $count = 0;

                foreach ($etudiantsClasse as $etudiantClasse) {
                    $totalPresences = $etudiantClasse->presencesEtudiant()
                        ->whereHas('seance', function($query) use ($trimestre) {
                            $query->whereBetween('date_debut', [$trimestre['debut'], $trimestre['fin']]);
                        })->count();

                    $presents = $etudiantClasse->presencesEtudiant()
                        ->where('statut', 'present')
                        ->whereHas('seance', function($query) use ($trimestre) {
                            $query->whereBetween('date_debut', [$trimestre['debut'], $trimestre['fin']]);
                        })->count();

                    if ($totalPresences > 0) {
                        $totalTaux += ($presents / $totalPresences) * 100;
                        $count++;
                    }
                }

                $assiduiteClasseTrimestre[] = [
                    'trimestre' => $trimestre['nom'],
                    'taux' => $count > 0 ? round($totalTaux / $count, 1) : 0
                ];
            }
        }

        // Récupérer les alertes de présence à risque pour l'enfant
        $alertes = app(\App\Services\AlerteService::class)->getAlertesEtudiant($etudiant->id);

        return view('parent.statistiques', compact('presenceSemaine', 'assiduiteTrimestre', 'assiduiteClasseTrimestre', 'etudiant', 'alertes'));
    }

    public function presenceParEtudiant($classeId, $dateDebut, $dateFin)
    {
        $classe = Classe::findOrFail($classeId);
        $etudiants = $classe->etudiants;
        $dateDebut = Carbon::parse($dateDebut);
        $dateFin = Carbon::parse($dateFin);

        $labels = [];
        $data = [];
        $colors = [];
        $etudiantsData = [];

        foreach ($etudiants as $etudiant) {
            $total = Presence::where('etudiant_id', $etudiant->id)
                ->whereBetween('date', [$dateDebut, $dateFin])
                ->count();
            $presents = Presence::where('etudiant_id', $etudiant->id)
                ->whereBetween('date', [$dateDebut, $dateFin])
                ->where('statut', 'present')
                ->count();
            $taux = $total > 0 ? round(($presents / $total) * 100, 2) : 0;
            $etudiantsData[] = [
                'label' => $etudiant->prenom . ' ' . $etudiant->nom,
                'taux' => $taux
            ];
        }
        // Tri décroissant
        usort($etudiantsData, function($a, $b) { return $b['taux'] <=> $a['taux']; });
        foreach ($etudiantsData as $item) {
            $labels[] = $item['label'];
            $data[] = $item['taux'];
            // Couleur selon le taux
            if ($item['taux'] >= 90) {
                $colors[] = '#006400';
            } elseif ($item['taux'] >= 85) {
                $colors[] = '#32CD32';
            } elseif ($item['taux'] > 15) {
                $colors[] = '#FFA500';
            } else {
                $colors[] = '#FF0000';
            }
        }
        return view('statistiques.presence_par_etudiant', [
            'labels' => $labels,
            'data' => $data,
            'colors' => $colors,
            'classe' => $classe,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
        ]);
    }

    private function getTrimestres()
    {
        $annee = Carbon::now()->year;
        return [
            [
                'nom' => 'T1',
                'debut' => Carbon::create($annee, 9, 1),
                'fin' => Carbon::create($annee, 12, 31)
            ],
            [
                'nom' => 'T2',
                'debut' => Carbon::create($annee + 1, 1, 1),
                'fin' => Carbon::create($annee + 1, 3, 31)
            ],
            [
                'nom' => 'T3',
                'debut' => Carbon::create($annee + 1, 4, 1),
                'fin' => Carbon::create($annee + 1, 6, 30)
            ]
        ];
    }

    private function calculerTauxPresenceCoordinateur($classeIds)
    {
        $total = Presence::whereHas('seance', function ($query) use ($classeIds) {
            $query->whereIn('classe_id', $classeIds);
        })->count();

        if ($total === 0) return 0;

        $present = Presence::where('statut', 'present')
            ->whereHas('seance', function ($query) use ($classeIds) {
                $query->whereIn('classe_id', $classeIds);
            })->count();

        return round(($present / $total) * 100, 2);
    }

    public function show(User $etudiant)
    {
        // Présence par module (% par module pour l'étudiant)
        $presences = Presence::with('seance.module')
            ->where('etudiant_id', $etudiant->id)
            ->get();

        $parModule = [];
        foreach ($presences as $presence) {
            $moduleNom = $presence->seance->module->nom ?? 'N/A';
            if (!isset($parModule[$moduleNom])) {
                $parModule[$moduleNom] = ['total' => 0, 'present' => 0];
            }
            $parModule[$moduleNom]['total']++;
            if ($presence->statut === 'present') {
                $parModule[$moduleNom]['present']++;
            }
        }
        $labelsModules = array_keys($parModule);
        $dataModules = array_map(function ($m) {
            return $m['total'] > 0 ? round(($m['present'] / $m['total']) * 100, 1) : 0;
        }, array_values($parModule));

        // Évolution mensuelle (nombre de présences par mois)
        $parMois = [];
        foreach ($presences as $presence) {
            $mois = Carbon::parse($presence->date)->format('Y-m');
            if (!isset($parMois[$mois])) {
                $parMois[$mois] = 0;
            }
            if ($presence->statut === 'present') {
                $parMois[$mois]++;
            }
        }
        ksort($parMois);
        $labelsMensuelles = array_keys($parMois);
        $dataMensuelles = array_values($parMois);

        // Répartition des types
        $repartitionTypes = [
            'present' => $presences->where('statut', 'present')->count(),
            'retard' => $presences->where('statut', 'retard')->count(),
            'absent' => $presences->where('statut', 'absent')->count(),
        ];

        return view('statistiques.show', [
            'etudiant' => $etudiant,
            'labelsModules' => $labelsModules,
            'dataModules' => $dataModules,
            'labelsMensuelles' => $labelsMensuelles,
            'dataMensuelles' => $dataMensuelles,
            'repartitionTypes' => $repartitionTypes,
        ]);
    }
}
