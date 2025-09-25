<?php

namespace App\Services;

use App\Models\Seance;
use App\Models\Presence;
use App\Models\User;
use App\Models\Module;
use App\Models\Classe;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EnseignantService
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Récupère les données du tableau de bord enseignant
     */
    public function getDashboardData(User $user): array
    {
        $statistiquesRapides = $this->dashboardService->getStatistiquesRapides($user);
        $seancesFutures = $this->dashboardService->getSeancesFutures($user);
        $stats = $this->dashboardService->getStatistiquesParClasse($user);
        $etudiantsRisque = $this->dashboardService->getEtudiantsRisque($user);
        $emploisDuTemps = $this->dashboardService->getEmploiDuTempsHebdomadaire($user);
        $donneesGraphique = $this->dashboardService->getDonneesGraphique($user);

        return array_merge(
            $statistiquesRapides,
            compact('seancesFutures', 'stats', 'etudiantsRisque', 'emploisDuTemps'),
            $donneesGraphique
        );
    }

    /**
     * Récupère les séances avec filtres pour l'enseignant
     */
    public function getSeancesAvecFiltres(User $enseignant, Request $request): array
    {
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

        $seancesAujourdhui = $this->getSeancesAujourdhui($enseignant);
        $seancesCetteSemaine = $this->getSeancesCetteSemaine($enseignant);

        $classes = $enseignant->seancesEnseignant()
            ->accessibleByEnseignant()
            ->with('classe')
            ->get()
            ->pluck('classe.nom')
            ->unique();

        $modules = $enseignant->seancesEnseignant()
            ->accessibleByEnseignant()
            ->with('module')
            ->get()
            ->pluck('module.nom')
            ->unique();

        return compact(
            'seances', 'classes', 'modules', 'classe', 'module', 'date', 'sort', 'direction',
            'seancesAujourdhui', 'seancesCetteSemaine'
        );
    }

    /**
     * Récupère les séances à venir et passées
     */
    public function getSeancesAVenirEtPassees(User $enseignant): array
    {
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

        return compact('seancesAVenir', 'seancesPassees');
    }

    /**
     * Récupère les données statistiques pour l'enseignant
     */
    public function getStatistiquesData(User $enseignant): array
    {
        $stats = [];
        $classes = $enseignant->seancesEnseignant()
            ->accessibleByEnseignant()
            ->with('classe')
            ->get()
            ->pluck('classe.nom')
            ->unique();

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

        return compact('stats', 'chartClasses', 'chartData', 'backgroundColors', 'borderColors');
    }

    /**
     * Récupère les données pour la saisie de présence
     */
    public function getSaisiePresenceData(int $seanceId, User $user): array
    {
        $seance = Seance::with([
            'module',
            'classe.etudiants' => function ($query) {
                $query->where('role', 'etudiant');
            },
            'enseignant',
            'presences'
        ])->findOrFail($seanceId);

        $canSaisir = $this->canSaisirSeance($seance, $user);
        $hasPresences = $seance->hasPresences();
        $daysLeft = $this->getDaysLeftForModification($seance);

        if (!$canSaisir) {
            return [
                'error' => 'Accès non autorisé ou période de modification dépassée.',
                'redirect' => route('enseignant.dashboard')
            ];
        }

        $etudiants = $seance->classe ? $seance->classe->etudiants : collect();
        $message = $etudiants->isEmpty() ? "Aucun étudiant n'est actuellement associé à la classe " . ($seance->classe?->nom ?? 'N/A') . "." : null;
        $presences = $seance->presences->pluck('statut', 'etudiant_id')->toArray();
        $presenceMessage = $hasPresences ? "Présences déjà saisies. Vous avez encore {$daysLeft} jours pour modifier." : null;

        // Préparer les alertes
        $alerts = [];
        $validationErrors = session('errors');
        if ($validationErrors && $validationErrors->any()) {
            $alerts[] = [
                'color' => 'red',
                'title' => 'Erreur',
                'message' => implode('<br>', $validationErrors->all())
            ];
        }
        if ($hasPresences) {
            $alerts[] = [
                'color' => 'yellow',
                'title' => 'Présences déjà saisies',
                'message' => $presenceMessage
            ];
        }

        // Préparer les étudiants avec leurs statuts
        $etudiants = $etudiants->map(function ($etudiant) use ($presences) {
            $etudiant->selected_status = $presences[$etudiant->id] ?? null;
            $etudiant->has_error = false;
            return $etudiant;
        });

        return compact('seance', 'etudiants', 'message', 'presences', 'canSaisir', 'hasPresences', 'daysLeft', 'presenceMessage', 'alerts');
    }

    /**
     * Enregistre les présences pour une séance
     */
    public function enregistrerPresences(int $seanceId, array $presencesData, User $user): array
    {
        $seance = Seance::findOrFail($seanceId);

        if (!$this->canSaisirSeance($seance, $user)) {
            return [
                'error' => true,
                'message' => 'Vous n\'êtes pas autorisé à saisir les présences pour cette séance.'
            ];
        }

        foreach ($presencesData as $etudiantId => $statut) {
            Presence::updateOrCreate(
                ['seance_id' => $seance->id, 'etudiant_id' => $etudiantId],
                ['statut' => $statut]
            );
        }

        return [
            'success' => true,
            'message' => 'Les présences ont été enregistrées avec succès.',
            'redirect' => route('enseignant.dashboard')
        ];
    }

    /**
     * Récupère l'emploi du temps avec pagination
     */
    public function getEmploiDuTempsData(User $user, Request $request): array
    {
        $semaine = $request->query('semaine');
        $lundi = $semaine
            ? Carbon::parse($semaine)->startOfWeek(Carbon::MONDAY)
            : Carbon::now()->startOfWeek(Carbon::MONDAY);

        $lundiPrecedent = $lundi->copy()->subWeek();
        $lundiSuivant = $lundi->copy()->addWeek();

        $emplois = \App\Models\EmploiDuTemps::where('enseignant_id', $user->id)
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

        $emploisSemaine = \App\Models\EmploiDuTemps::where('enseignant_id', $user->id)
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

        return compact(
            'lundi',
            'lundiPrecedent',
            'lundiSuivant',
            'historiqueEmplois',
            'emploiParClasse',
            'semainesDisponibles'
        );
    }

    /**
     * Méthodes privées utilitaires
     */
    private function getSeancesAujourdhui(User $user): int
    {
        return Seance::where('enseignant_id', $user->id)
            ->accessibleByEnseignant()
            ->whereDate('date_debut', Carbon::today())
            ->count();
    }

    private function getSeancesCetteSemaine(User $user): int
    {
        return Seance::where('enseignant_id', $user->id)
            ->accessibleByEnseignant()
            ->whereBetween('date_debut', [
                Carbon::now()->startOfWeek(Carbon::MONDAY),
                Carbon::now()->endOfWeek(Carbon::FRIDAY)
            ])
            ->count();
    }

    private function canSaisirSeance(Seance $seance, User $user): bool
    {
        $now = now();
        $twoWeeksAfterStart = Carbon::parse($seance->date_debut)->addDays(14)->endOfDay();
        $isWithinTwoWeeks = $now->lessThanOrEqualTo($twoWeeksAfterStart);
        $isTodayOrPast = Carbon::parse($seance->date_debut)->startOfDay()->lessThanOrEqualTo($now->startOfDay());

        if ($user->isEnseignant() && $seance->type === 'presentiel' && $seance->etat === 'normale' && $seance->enseignant_id === $user->id && $isWithinTwoWeeks && $isTodayOrPast) {
            return true;
        }
        if ($user->isCoordinateur() && in_array($seance->type, ['elearning', 'workshop']) && $seance->etat === 'normale' && $isWithinTwoWeeks && $isTodayOrPast) {
            return true;
        }
        if ($user->hasRole('admin') && $seance->etat === 'normale' && $isWithinTwoWeeks && $isTodayOrPast) {
            return true;
        }
        return false;
    }

    private function getDaysLeftForModification(Seance $seance): int
    {
        $now = now();
        $twoWeeksAfterStart = Carbon::parse($seance->date_debut)->addDays(14)->endOfDay();

        if ($now->greaterThan($twoWeeksAfterStart)) {
            return 0;
        }

        return $twoWeeksAfterStart->diffInDays($now);
    }
}
