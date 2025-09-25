<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use App\Models\Seance;
use App\Models\User;
use App\Models\EmploiDuTemps;
use App\Services\EnseignantService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EnseignantController extends Controller
{
    protected EnseignantService $enseignantService;

    public function __construct(EnseignantService $enseignantService)
    {
        $this->enseignantService = $enseignantService;
    }

    public function dashboard(Request $request)
    {
        $user = auth()->user();

        // Dates formatées
        $aujourdhui = Carbon::now()->format('d/m/Y');
        $semaineNumero = Carbon::now()->weekOfYear;
        $debutSemaine = Carbon::now()->startOfWeek(Carbon::MONDAY)->format('d/m/Y');
        $finSemaine = Carbon::now()->endOfWeek(Carbon::FRIDAY)->format('d/m/Y');

        // Jours de la semaine avec dates
        $joursSemaine = [
            ['nom' => 'lundi', 'date' => Carbon::now()->startOfWeek(Carbon::MONDAY)->format('d/m')],
            ['nom' => 'mardi', 'date' => Carbon::now()->startOfWeek(Carbon::MONDAY)->addDays(1)->format('d/m')],
            ['nom' => 'mercredi', 'date' => Carbon::now()->startOfWeek(Carbon::MONDAY)->addDays(2)->format('d/m')],
            ['nom' => 'jeudi', 'date' => Carbon::now()->startOfWeek(Carbon::MONDAY)->addDays(3)->format('d/m')],
            ['nom' => 'vendredi', 'date' => Carbon::now()->startOfWeek(Carbon::MONDAY)->addDays(4)->format('d/m')],
        ];

        // Utiliser le service pour récupérer les données
        $dashboardData = $this->enseignantService->getDashboardData($user);

        // Ajouter les classes CSS aux stats
        $stats = $dashboardData['stats'];
        foreach ($stats as $key => $stat) {
            $taux = $stat['taux'];
            $stats[$key]['bar_class'] = $taux >= 80 ? 'bg-green-500' : ($taux >= 60 ? 'bg-yellow-500' : 'bg-red-500');
            $stats[$key]['text_class'] = $taux >= 80 ? 'text-green-600' : ($taux >= 60 ? 'text-yellow-600' : 'text-red-600');
        }

        return view('enseignant.dashboard', array_merge(compact(
            'user',
            'aujourdhui',
            'semaineNumero',
            'debutSemaine',
            'finSemaine',
            'joursSemaine'
        ), $dashboardData));
    }

    private function isToday($jourSemaine)
    {
        $joursMap = [
            'lundi' => Carbon::MONDAY,
            'mardi' => Carbon::TUESDAY,
            'mercredi' => Carbon::WEDNESDAY,
            'jeudi' => Carbon::THURSDAY,
            'vendredi' => Carbon::FRIDAY,
        ];

        $jourSemaine = strtolower($jourSemaine);
        if (!isset($joursMap[$jourSemaine])) {
            return false;
        }

        return Carbon::now()->dayOfWeekIso === $joursMap[$jourSemaine];
    }

    private function isPast($jourSemaine)
    {
        $joursMap = [
            'lundi' => Carbon::MONDAY,
            'mardi' => Carbon::TUESDAY,
            'mercredi' => Carbon::WEDNESDAY,
            'jeudi' => Carbon::THURSDAY,
            'vendredi' => Carbon::FRIDAY,
        ];

        $jourSemaine = strtolower($jourSemaine);
        if (!isset($joursMap[$jourSemaine])) {
            return false;
        }

        return Carbon::now()->dayOfWeekIso > $joursMap[$jourSemaine];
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
            ->accessibleByEnseignant()
            ->with(['module', 'classe'])
            ->whereBetween('date_debut', [now()->subWeeks(4), now()->addWeeks(4)]);

        if ($classe) {
            $query->whereHas('classe', function($q) use ($classe) {
                $q->where('nom', $classe);
            });
        }
        if ($module) {
            $query->whereHas('module', function($q) use ($module) {
                $q->where('nom', 'like', "%$module%")
                  ->orWhere('code', 'like', "%$module%");
            });
        }
        if ($date) {
            $query->whereDate('date_debut', $date);
        }

        $seances = $query->orderBy($sort, $direction)->paginate(12)->appends($request->all());

        $seancesAujourdhui = $enseignant->seancesEnseignant()
            ->accessibleByEnseignant()
            ->whereBetween('date_debut', [now()->startOfDay(), now()->endOfDay()])
            ->count();

        $seancesCetteSemaine = $enseignant->seancesEnseignant()
            ->accessibleByEnseignant()
            ->whereBetween('date_debut', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        $classes = $enseignant->seancesEnseignant()->accessibleByEnseignant()->with('classe')->get()->pluck('classe.nom')->unique();
        $modules = $enseignant->seancesEnseignant()->accessibleByEnseignant()->with('module')->get()->pluck('module.nom')->unique();

        return view('enseignant.presences', compact(
            'seances', 'classes', 'modules', 'classe', 'module', 'date', 'sort', 'direction',
            'seancesAujourdhui', 'seancesCetteSemaine'
        ));
    }

    public function seances()
    {
        $enseignant = auth()->user();
        $now = now();

        $seancesAVenir = $enseignant->seancesEnseignant()
            ->accessibleByEnseignant()
            ->with(['module', 'classe'])
            ->where('date_debut', '>=', $now)
            ->orderBy('date_debut', 'asc')
            ->get();

        $seancesPassees = $enseignant->seancesEnseignant()
            ->accessibleByEnseignant()
            ->with(['module', 'classe'])
            ->where('date_debut', '<', $now)
            ->orderBy('date_debut', 'desc')
            ->get();

        return view('enseignant.seances', compact('seancesAVenir', 'seancesPassees'));
    }

    public function statistiques()
    {
        $enseignant = auth()->user();

        $stats = [];
        $classes = $enseignant->seancesEnseignant()
            ->accessibleByEnseignant()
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
                ->accessibleByEnseignant()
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

        $chartClasses = $classes->toArray();
        $chartData = array_map(function($stat) {
            return $stat['taux'];
        }, $stats);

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

public function saisirPresence($seanceId)
    {
        $seance = Seance::with([
            'module',
            'classe.etudiants' => function ($query) {
                $query->where('role', 'etudiant');
            },
            'enseignant',
            'presences'
        ])->findOrFail($seanceId);

        $this->authorize('view', $seance);

        $user = auth()->user();
        $canSaisir = $seance->canSaisir($user);
        $hasPresences = $seance->hasPresences();
        $daysLeft = $seance->daysLeftForModification();

        if (!$canSaisir) {
            Log::warning('EnseignantController::saisirPresence - Accès non autorisé', [
                'seance_id' => $seance->id,
                'user_id' => $user->id,
                'user_role' => $user->role,
            ]);
            return redirect()->route('enseignant.dashboard')->with('error', 'Accès non autorisé ou période de modification dépassée.');
        }

        $etudiants = $seance->classe ? $seance->classe->etudiants : collect();
        $message = $etudiants->isEmpty() ? "Aucun étudiant n'est actuellement associé à la classe " . ($seance->classe?->nom ?? 'N/A') . "." : null;
        $presenceMessage = $hasPresences ? "Présences déjà saisies. Vous avez encore {$daysLeft} jours pour modifier." : null;

        $etudiants = $etudiants->map(function ($etudiant) use ($seance) {
            $presence = $seance->presences->firstWhere('etudiant_id', $etudiant->id);
            $etudiant->selected_status = $presence ? $presence->statut : 'present';
            $etudiant->has_error = false;
            return $etudiant;
        });

        $alerts = [];
        $validationErrors = session('errors');
        if ($validationErrors && $validationErrors->any()) {
            $alerts[] = [
                'color' => 'red',
                'title' => 'Erreur de validation',
                'message' => implode('<br>', $validationErrors->all()),
            ];
        }
        if ($hasPresences) {
            $alerts[] = [
                'color' => 'yellow',
                'title' => 'Présences déjà saisies',
                'message' => $presenceMessage,
            ];
        }
        if ($message) {
            $alerts[] = [
                'color' => 'red',
                'title' => 'Aucun étudiant',
                'message' => $message,
            ];
        }

        Log::info('EnseignantController::saisirPresence', [
            'seance_id' => $seance->id,
            'classe_id' => $seance->classe?->id,
            'classe_nom' => $seance->classe?->nom,
            'etudiants_count' => $etudiants->count(),
            'etudiants_ids' => $etudiants->pluck('id')->toArray(),
            'selected_statuses' => $etudiants->pluck('selected_status', 'id')->toArray(),
        ]);

        return view('enseignant.saisie-presences', compact('seance', 'etudiants', 'message', 'canSaisir', 'hasPresences', 'daysLeft', 'presenceMessage', 'alerts'));
    }

    public function enregistrerPresence(Request $request, $seanceId)
    {
        Log::info('EnseignantController::enregistrerPresence - Début', [
            'seance_id' => $seanceId,
            'request_data' => $request->all(),
        ]);

        $seance = Seance::findOrFail($seanceId);
        $this->authorize('update', $seance);

        $user = auth()->user();
        if (!$seance->canSaisir($user)) {
            Log::warning('EnseignantController::enregistrerPresence - Accès non autorisé', [
                'seance_id' => $seance->id,
                'user_id' => $user->id,
                'user_role' => $user->role,
            ]);
            return redirect()->route('enseignant.dashboard')->withErrors(['error' => 'Vous n\'êtes pas autorisé à saisir les présences pour cette séance.']);
        }

        $validated = $request->validate([
            'presences' => 'required|array',
            'presences.*' => 'in:present,retard,absent',
        ]);

        try {
            foreach ($validated['presences'] as $etudiantId => $statut) {
                Presence::updateOrCreate(
                    ['seance_id' => $seance->id, 'etudiant_id' => $etudiantId],
                    ['statut' => $statut]
                );
            }
        } catch (\Exception $e) {
            Log::error('EnseignantController::enregistrerPresence - Erreur lors de l\'enregistrement', [
                'seance_id' => $seance->id,
                'error' => $e->getMessage(),
                'request_data' => $request->all(),
            ]);
            return redirect()->back()->withErrors(['error' => 'Une erreur est survenue lors de l\'enregistrement des présences : ' . $e->getMessage()]);
        }

        Log::info('EnseignantController::enregistrerPresence - Présences enregistrées', [
            'seance_id' => $seance->id,
            'etudiants' => array_keys($validated['presences']),
        ]);

        return redirect()->route('enseignant.dashboard')->with('success', 'Les présences ont été enregistrées avec succès.');
    }

    public function emploiDuTemps(Request $request)
    {
        $semaine = $request->query('semaine');
        $lundi = $semaine
            ? Carbon::parse($semaine)->startOfWeek(Carbon::MONDAY)
            : Carbon::now()->startOfWeek(Carbon::MONDAY);

        $lundiPrecedent = $lundi->copy()->subWeek();
        $lundiSuivant = $lundi->copy()->addWeek();

        $emplois = EmploiDuTemps::where('enseignant_id', auth()->id())
            ->where('est_publie', true)
            ->where('type', 'presentiel')
            ->with(['classe', 'module', 'enseignant'])
            ->orderBy('date_debut_semaine', 'desc')
            ->get();

        $historiqueEmplois = $emplois->each(function ($emploi) {
            $debutSemaine = Carbon::parse($emploi->date_debut_semaine);
            $finSemaine = $debutSemaine->copy()->addDays(4);
            $emploi->semaine_formatee = $debutSemaine->weekOfYear;
            $emploi->periode_formatee = $debutSemaine->format('d/m/Y') . ' - ' . $finSemaine->format('d/m/Y');
        });

        $emploisSemaine = EmploiDuTemps::where('enseignant_id', auth()->id())
            ->where('est_publie', true)
            ->where('type', 'presentiel')
            ->whereDate('date_debut_semaine', $lundi)
            ->with(['classe.etudiants', 'module'])
            ->get();

        $emploiParClasse = $emploisSemaine->groupBy('classe_id')->map(function ($emplois, $classeId) {
            return [
                'classe' => $emplois->first()->classe,
                'emplois' => $emplois->groupBy('jour_semaine'),
            ];
        });

        $semainesDisponibles = $emplois->map(function ($emploi) {
            $debutSemaine = Carbon::parse($emploi->date_debut_semaine)->startOfWeek(Carbon::MONDAY);
            return [
                'lundi'   => $debutSemaine->format('Y-m-d'),
                'semaine' => $debutSemaine->weekOfYear,
                'periode' => $debutSemaine->format('d/m/Y') . ' - ' . $debutSemaine->copy()->addDays(4)->format('d/m/Y'),
            ];
        })->unique('lundi')->values();

        return view('enseignant.emploi-du-temps', compact(
            'lundi',
            'lundiPrecedent',
            'lundiSuivant',
            'historiqueEmplois',
            'emploiParClasse',
            'semainesDisponibles'
        ));
    }

    /**
     * Get type label for display
     */
    private function getTypeLabel($type)
    {
        switch ($type) {
            case 'presentiel':
                return 'Présentiel';
            case 'elearning':
                return 'E-learning';
            case 'workshop':
                return 'Workshop';
            default:
                return 'Cours';
        }
    }

    /**
     * Get CSS class for type styling
     */
    private function getTypeClass($type)
    {
        switch ($type) {
            case 'presentiel':
                return 'bg-blue-100 text-blue-800';
            case 'elearning':
                return 'bg-green-100 text-green-800';
            case 'workshop':
                return 'bg-purple-100 text-purple-800';
            default:
                return 'bg-gray-100 text-gray-800';
        }
    }

    /**
     * Get icon path for type
     */
    private function getTypeIconPath($type)
    {
        switch ($type) {
            case 'presentiel':
                return 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z';
            case 'elearning':
                return 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z';
            case 'workshop':
                return 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z';
            default:
                return 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z';
        }
    }

    /**
     * Get icon color class for type
     */
    private function getTypeIconColor($type)
    {
        switch ($type) {
            case 'presentiel':
                return 'text-blue-600';
            case 'elearning':
                return 'text-green-600';
            case 'workshop':
                return 'text-purple-600';
            default:
                return 'text-gray-600';
        }
    }

    public function stats()
    {
        // Récupération des données (exemple)
        $stats = []; // Supposons que ceci est récupéré depuis un modèle ou un repository
        // Exemple : $stats = Presence::getStatsByClass();

        // Calcul des statistiques agrégées
        $totalPresences = array_sum(array_column($stats, 'total'));
        $totalPresents = array_sum(array_column($stats, 'present'));
        $tauxMoyen = $totalPresences > 0 ? round(($totalPresents / $totalPresences) * 100) : 0;

        // Données pour les graphiques (exemple)
        $chartClasses = array_keys($stats);
        $chartData = array_column($stats, 'taux');
        $backgroundColors = array_map(function ($taux) {
            return $taux >= 80 ? 'rgba(34, 197, 94, 0.7)' : ($taux >= 60 ? 'rgba(234, 179, 8, 0.7)' : 'rgba(239, 68, 68, 0.7)');
        }, $chartData);
        $borderColors = array_map(function ($taux) {
            return $taux >= 80 ? 'rgba(34, 197, 94, 1)' : ($taux >= 60 ? 'rgba(234, 179, 8, 1)' : 'rgba(239, 68, 68, 1)');
        }, $chartData);

        // Données pour les alertes (exemple)
        $alertes = []; // Supposons que ceci est préparé ailleurs

        return view('enseignant.statistiques', compact(
            'stats',
            'totalPresences',
            'totalPresents',
            'tauxMoyen',
            'chartClasses',
            'chartData',
            'backgroundColors',
            'borderColors',
            'alertes'
        ));
    }
}

