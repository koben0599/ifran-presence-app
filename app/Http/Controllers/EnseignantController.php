<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presence;
use App\Models\Seance;
use App\Models\User;
use App\Models\EmploiDuTemps;

class EnseignantController extends Controller
{
    /**
     * Affiche le tableau de bord de l'enseignant
     */
    public function dashboard()
    {
        $enseignant = auth()->user();

        // Récupérer toutes les classes où l'enseignant a des séances
        $classes = $enseignant->seancesEnseignant()
            ->with('classe')
            ->get()
            ->pluck('classe')
            ->unique('id')
            ->filter();

        $seancesParClasse = [];

        $debutSemaineProchaine = now()->addWeek()->startOfWeek();
        $finSemaineProchaine = now()->addWeek()->endOfWeek();

        foreach ($classes as $classe) {
            // Séances de la semaine prochaine
            $seancesSemaineProchaine = $enseignant->seancesEnseignant()
                ->where('classe_id', $classe->id)
                ->whereBetween('date_debut', [$debutSemaineProchaine, $finSemaineProchaine])
                ->with(['module', 'classe'])
                ->orderBy('date_debut')
                ->get();

            // Séances passées (avant aujourd'hui)
            $seancesPassees = $enseignant->seancesEnseignant()
                ->where('classe_id', $classe->id)
                ->where('date_debut', '<', now())
                ->with(['module', 'classe'])
                ->orderByDesc('date_debut')
                ->get();

            $seancesParClasse[$classe->nom] = [
                'semaine_prochaine' => $seancesSemaineProchaine,
                'historique' => $seancesPassees,
            ];
        }

        // Récupérer toutes les séances de l'enseignant pour les statistiques
        $seances = $enseignant->seancesEnseignant()
            ->with(['module', 'classe'])
            ->orderBy('date_debut')
            ->get();

        // Récupérer les séances futures pour la section "Mes prochaines séances"
        $now = now();
        $seancesFutures = $enseignant->seancesEnseignant()
            ->with(['module', 'classe'])
            ->where('date_debut', '>=', $now)
            ->orderBy('date_debut', 'asc')
            ->get()
            ->map(function($seance) use ($enseignant, $now) {
                $dateDebut = \Carbon\Carbon::parse($seance->date_debut);
                $seance->has_begun = $dateDebut <= $now;
                $seance->can_saisir = $enseignant->isEnseignant() && $seance->type === 'presentiel' && $seance->has_begun;
                return $seance;
            });

        // Statistiques de présence par classe
        $stats = [];
        foreach ($classes as $classe) {
            $seancesClasse = $enseignant->seancesEnseignant()
                ->where('classe_id', $classe->id)
                ->pluck('id');
            $totalPresences = \App\Models\Presence::whereIn('seance_id', $seancesClasse)->count();
            $presents = \App\Models\Presence::whereIn('seance_id', $seancesClasse)
                ->where('statut', 'present')
                ->count();

            $stats[$classe->nom] = [
                'total' => $totalPresences,
                'present' => $presents,
                'taux' => $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 0
            ];
        }

        // Taux moyen (pré-calcul pour éviter la logique en Blade)
        $totalPresences = 0;
        $totalPresents = 0;
        foreach ($stats as $stat) {
            $totalPresences += $stat['total'];
            $totalPresents += $stat['present'];
        }
        $tauxMoyen = $totalPresences > 0 ? round(($totalPresents / $totalPresences) * 100) : 0;

        // Étudiants à risque (< 40% sur les séances de l'enseignant)
        $etudiantsRisque = [];
        $seancesIds = $enseignant->seancesEnseignant()->pluck('id');
        if ($seancesIds->isNotEmpty()) {
            $etudiants = User::where('role', 'etudiant')
                ->whereHas('presencesEtudiant', function ($query) use ($seancesIds) {
                    $query->whereIn('seance_id', $seancesIds);
                })
                ->with([
                    'presencesEtudiant' => function ($query) use ($seancesIds) {
                        $query->whereIn('seance_id', $seancesIds);
                    },
                    'classe',
                ])
                ->get();

            foreach ($etudiants as $etudiant) {
                $presencesCount = $etudiant->presencesEtudiant->count();
                $presentsCount = $etudiant->presencesEtudiant->where('statut', 'present')->count();
                $taux = $presencesCount > 0 ? ($presentsCount / $presencesCount) * 100 : 100;
                if ($taux < 40) {
                    $etudiantsRisque[] = [
                        'etudiant' => $etudiant,
                        'taux' => round($taux, 2),
                        'classe' => $etudiant->classe->nom ?? 'Non définie',
                    ];
                }
            }
        }

        // Emploi du temps hebdomadaire groupé avec indicateurs
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
        $emploisDuTemps = EmploiDuTemps::with(['module', 'classe'])
            ->where('enseignant_id', $enseignant->id)
            ->where('est_publie', true)
            ->where('est_actif', true)
            ->where('date_debut_semaine', '<=', $endOfWeek)
            ->where('date_fin_semaine', '>=', $startOfWeek)
            ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
            ->orderBy('heure_debut')
            ->get()
            ->map(function ($emploi) use ($joursSemaine, $startOfWeek) {
                $indexJour = array_search($emploi->jour_semaine, $joursSemaine);
                $jourDate = $startOfWeek->copy()->addDays($indexJour !== false ? $indexJour : 0);
                $heureDebut = \Carbon\Carbon::parse($emploi->heure_debut);
                $heureFin = \Carbon\Carbon::parse($emploi->heure_fin);
                $maintenant = now();
                $emploi->jour_date = $jourDate;
                $emploi->jour_is_today = $jourDate->isToday();
                $emploi->jour_is_past = $jourDate->isPast() && !$jourDate->isToday();
                $emploi->peut_saisir = $emploi->jour_is_today
                    && $maintenant->between($heureDebut->copy()->subMinutes(15), $heureFin->copy()->addMinutes(15))
                    && $emploi->type === 'presentiel';
                return $emploi;
            })
            ->groupBy('jour_semaine');

        return view('enseignant.dashboard', compact(
            'seancesParClasse', 'classes', 'seances', 'seancesFutures', 'stats', 'tauxMoyen',
            'etudiantsRisque', 'emploisDuTemps', 'joursSemaine'
        ));
    }

    public function presences(Request $request)
    {
        $enseignant = auth()->user();
        $classe = $request->get('classe');
        $module = $request->get('module');
        $date = $request->get('date');
        $sort = $request->get('sort', 'date_debut');
        $direction = $request->get('direction', 'desc');

        $query = $enseignant->seancesEnseignant()
            ->with(['module', 'classe'])
            ->where('type', 'presentiel')
            ->whereBetween('date_debut', [now()->subWeeks(4), now()->addWeeks(4)]);

        if ($classe) {
            $query->whereHas('classe', function($q) use ($classe) {
                $q->where('nom', $classe);
            });
        }
        if ($module) {
            $query->whereHas('module', function($q) use ($module) {
                $q->where('nom', 'like', "%$module%")
                  ->orWhere('code', 'like', "%$module%") ;
            });
        }
        if ($date) {
            $query->whereDate('date_debut', $date);
        }
        $seances = $query->orderBy($sort, $direction)->paginate(12)->appends($request->all());
        $classes = $enseignant->seancesEnseignant()->with('classe')->get()->pluck('classe.nom')->unique();
        $modules = $enseignant->seancesEnseignant()->with('module')->get()->pluck('module.nom')->unique();
        return view('enseignant.presences', compact('seances', 'classes', 'modules', 'classe', 'module', 'date', 'sort', 'direction'));
    }

    public function seances()
    {
        $enseignant = auth()->user();
        $now = now();

        // Séances à venir (y compris aujourd'hui)
        $seancesAVenir = $enseignant->seancesEnseignant()
            ->with(['module', 'classe'])
            ->where('date_debut', '>=', $now)
            ->orderBy('date_debut', 'asc')
            ->get();

        // Séances passées
        $seancesPassees = $enseignant->seancesEnseignant()
            ->with(['module', 'classe'])
            ->where('date_debut', '<', $now)
            ->orderBy('date_debut', 'desc')
            ->get();

        return view('enseignant.seances', compact('seancesAVenir', 'seancesPassees'));
    }

    public function statistiques()
    {
        $enseignant = auth()->user();

        // Statistiques de présence par classe
        $stats = [];
        $classes = $enseignant->seancesEnseignant()
            ->with('classe')
            ->get()
            ->pluck('classe.nom')
            ->unique();

        $alertes = [];
        foreach ($classes as $classeNom) {
            $classe = \App\Models\Classe::where('nom', $classeNom)->first();
            if ($classe) {
                $alertes = array_merge($alertes, app(\App\Services\AlerteService::class)->getAlertesClasse($classe->id));
            }
        }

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

            $stats[$classeNom] = [
                'total' => $totalPresences,
                'present' => $presents,
                'taux' => $totalPresences > 0 ? round(($presents / $totalPresences) * 100, 2) : 0
            ];
        }

        // Données pour les graphiques
        $chartClasses = $classes->toArray();
        $chartData = array_map(function($stat) {
            return $stat['taux'];
        }, $stats);

        // Générer les couleurs dans le contrôleur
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

        return view('enseignant.statistiques', compact('stats', 'chartClasses', 'chartData', 'backgroundColors', 'borderColors', 'alertes'));
    }

    public function saisirPresence(Seance $seance)
    {
        $user = auth()->user();

        // Charger la séance avec la classe et ses étudiants
        $seance->load(['classe.etudiants', 'module', 'enseignant']);

        $etudiants = collect();
        if ($seance->classe) {
            // Utiliser la relation many-to-many pour récupérer tous les étudiants
            $etudiants = $seance->classe->etudiants()->where('role', 'etudiant')->get();

            // Debug pour diagnostiquer le problème
            \Log::info('DEBUG SAISIE PRESENCE', [
                'seance_id' => $seance->id,
                'classe_id' => $seance->classe->id,
                'classe_nom' => $seance->classe->nom,
                'etudiants_count' => $etudiants->count(),
                'etudiants_ids' => $etudiants->pluck('id')->toArray(),
                'classe_etudiants_relation' => $seance->classe->etudiants->count(),
            ]);

            // Si aucun étudiant trouvé via la relation, essayer via classe_id
            if ($etudiants->isEmpty()) {
                $etudiants = \App\Models\User::where('role', 'etudiant')
                    ->where('classe_id', $seance->classe->id)
                    ->get();

                \Log::info('DEBUG SAISIE PRESENCE - Fallback', [
                    'etudiants_via_classe_id_count' => $etudiants->count(),
                ]);
            }
        }

        $modifiable = true;
        $message = null;

        // Restriction de période de saisie/modification (2 semaines avant et après aujourd'hui)
        $now = now();
        $debutPeriode = $now->copy()->subWeeks(2);
        $finPeriode = $now->copy()->addWeeks(2);
        if ($seance->date_debut < $debutPeriode || $seance->date_debut > $finPeriode) {
            $modifiable = false;
            $message = "La période de saisie/modification des présences pour cette séance est dépassée.";
        }

        if (
            $user->id !== $seance->enseignant_id
            && !$user->hasRole('admin')
            && !$user->hasRole('coordinateur')
        ) {
            $modifiable = false;
            $message = "Vous n'êtes pas autorisé à saisir les présences pour ce cours.";
        }

        return view('enseignant.saisie-presences', compact('seance', 'etudiants', 'modifiable', 'message'));
    }

    public function enregistrerPresence(Request $request, Seance $seance)
    {
        // Vérifier que l'enseignant connecté est bien l'enseignant de cette séance
        if (auth()->user()->id !== $seance->enseignant_id) {
            return redirect()->route('enseignant.dashboard')->with('error', 'Accès non autorisé');
        }

        foreach ($request->presences as $etudiant_id => $statut) {
            Presence::updateOrCreate(
                ['etudiant_id' => $etudiant_id, 'seance_id' => $seance->id],
                ['statut' => $statut]
            );
        }

        return redirect()->route('enseignant.seances')->with('success', 'Présences enregistrées avec succès');
    }
}
