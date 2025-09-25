<?php

namespace App\Services;

use App\Models\Presence;
use App\Models\Seance;
use App\Models\User;
use App\Models\EmploiDuTemps;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DashboardService
{
    /**
     * Récupère les statistiques rapides pour le tableau de bord
     */
    public function getStatistiquesRapides(User $user): array
    {
        $aujourdhui = Carbon::now()->format('d/m/Y');
        $semaineNumero = Carbon::now()->weekOfYear;
        $debutSemaine = Carbon::now()->startOfWeek(Carbon::MONDAY)->format('d/m/Y');
        $finSemaine = Carbon::now()->endOfWeek(Carbon::FRIDAY)->format('d/m/Y');

        $seancesAujourdhui = $this->getSeancesAujourdhui($user);
        $seancesCetteSemaine = $this->getSeancesCetteSemaine($user);
        $tauxMoyen = $this->getTauxPresenceMoyen($user);

        return compact(
            'aujourdhui',
            'semaineNumero',
            'debutSemaine',
            'finSemaine',
            'seancesAujourdhui',
            'seancesCetteSemaine',
            'tauxMoyen'
        );
    }

    /**
     * Récupère les séances à venir pour le tableau de bord
     */
    public function getSeancesFutures(User $user): array
    {
        $seancesFutures = Seance::where('enseignant_id', $user->id)
            ->accessibleByEnseignant()
            ->where('date_debut', '>=', Carbon::now())
            ->where('date_debut', '<=', Carbon::now()->addWeeks(2))
            ->with(['module', 'classe'])
            ->orderBy('date_debut')
            ->get();

        return $seancesFutures->map(function ($seance) use ($user) {
            return $this->formatSeanceForDashboard($seance, $user);
        })->toArray();
    }

    /**
     * Récupère les statistiques par classe
     */
    public function getStatistiquesParClasse(User $user): array
    {
        $stats = [];
        $classes = Seance::where('enseignant_id', $user->id)
            ->accessibleByEnseignant()
            ->with('classe')
            ->get()
            ->pluck('classe')
            ->unique('id')
            ->filter(function ($classe) {
                return !is_null($classe) && !empty($classe->nom);
            });

        foreach ($classes as $classe) {
            $stats[$classe->nom] = $this->calculerStatistiquesClasse($user, $classe);
        }

        return $stats;
    }

    /**
     * Récupère les étudiants à risque
     */
    public function getEtudiantsRisque(User $user): array
    {
        $etudiantsRisque = [];
        $etudiants = User::where('role', 'etudiant')
            ->whereHas('presences', function ($query) use ($user) {
                $query->whereHas('seance', function ($q) use ($user) {
                    $q->where('enseignant_id', $user->id)->accessibleByEnseignant();
                });
            })
            ->with(['presences' => function ($query) use ($user) {
                $query->whereHas('seance', function ($q) use ($user) {
                    $q->where('enseignant_id', $user->id)->accessibleByEnseignant();
                });
            }, 'classe'])
            ->get();

        foreach ($etudiants as $etudiant) {
            $totalPresences = $etudiant->presences->count();
            $presencesPresent = $etudiant->presences->where('statut', 'present')->count();
            $taux = $totalPresences > 0 ? round(($presencesPresent / $totalPresences) * 100, 1) : 0;

            if ($taux < 50) {
                $etudiantsRisque[] = [
                    'etudiant' => $etudiant,
                    'classe' => $etudiant->classe->nom ?? 'Classe non définie',
                    'taux' => $taux,
                ];
            }
        }

        return $etudiantsRisque;
    }

    /**
     * Récupère l'emploi du temps hebdomadaire
     */
    public function getEmploiDuTempsHebdomadaire(User $user): array
    {
        $emploisDuTemps = EmploiDuTemps::where('enseignant_id', $user->id)
            ->where('semaine_annee', Carbon::now()->weekOfYear)
            ->where('statut', 'publie')
            ->where('est_actif', true)
            ->where('est_jour_ferie', false)
            ->where('est_malentendu', false)
            ->where('type', 'presentiel')
            ->with(['module', 'classe', 'enseignant'])
            ->get()
            ->groupBy('jour_semaine')
            ->mapWithKeys(function ($group, $key) {
                return [strtolower($key) => $group->map(function ($emploi) {
                    return $this->formatEmploiForDashboard($emploi);
                })];
            });

        return $emploisDuTemps->toArray();
    }

    /**
     * Récupère les données pour le graphique
     */
    public function getDonneesGraphique(User $user): array
    {
        $stats = $this->getStatistiquesParClasse($user);
        $chartClasses = array_keys($stats);
        $chartData = array_map(function ($stat) {
            return is_numeric($stat['taux']) ? $stat['taux'] : 0;
        }, $stats);

        return compact('chartClasses', 'chartData');
    }

    /**
     * Méthodes privées pour les calculs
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

    private function getTauxPresenceMoyen(User $user): float
    {
        $presences = Presence::whereHas('seance', function ($query) use ($user) {
            $query->where('enseignant_id', $user->id)->accessibleByEnseignant();
        })->get();

        $totalPresences = $presences->count();
        $presentCount = $presences->where('statut', 'present')->count();

        return $totalPresences > 0 ? round(($presentCount / $totalPresences) * 100, 1) : 0;
    }

    private function calculerStatistiquesClasse(User $user, $classe): array
    {
        $presences = Presence::whereHas('seance', function ($query) use ($user, $classe) {
            $query->where('enseignant_id', $user->id)
                  ->accessibleByEnseignant()
                  ->where('classe_id', $classe->id);
        })->get();

        $total = $presences->count();
        $present = $presences->where('statut', 'present')->count();
        $taux = $total > 0 ? round(($present / $total) * 100, 1) : 0;

        return [
            'taux' => $taux,
            'present' => $present,
            'total' => $total,
        ];
    }

    private function formatSeanceForDashboard(Seance $seance, User $user): array
    {
        $seance->date_formattee = Carbon::parse($seance->date_debut)->format('d/m H:i');
        $seance->can_saisir = $this->canSaisirSeance($seance, $user);
        $seance->has_begun = Carbon::parse($seance->date_debut)->isPast();

        // Add business logic for type display
        $seance->module_nom = $seance->module->nom ?? 'Module non défini';
        $seance->classe_nom = $seance->classe->nom ?? 'Classe non définie';
        $seance->type_label = $this->getTypeLabel($seance->type);
        $seance->type_class = $this->getTypeClass($seance->type);
        $seance->type_icon_path = $this->getTypeIconPath($seance->type);
        $seance->type_icon_color = $this->getTypeIconColor($seance->type);

        return $seance->toArray();
    }

    private function formatEmploiForDashboard(EmploiDuTemps $emploi): array
    {
        $emploi->peut_saisir = $emploi->isAujourdhui() && $emploi->type === 'presentiel';
        $emploi->jour_is_past = $this->isPast($emploi->jour_semaine);
        $emploi->heure_debut = Carbon::parse($emploi->heure_debut)->format('H:i');
        $emploi->heure_fin = Carbon::parse($emploi->heure_fin)->format('H:i');
        $emploi->jour_francais = $emploi->jour_francais;
        $emploi->type_francais = $emploi->type_francais;
        $emploi->couleur_type = $emploi->couleur_type;

        // Add business logic for type display
        $emploi->module_nom = $emploi->module->nom ?? 'Module non défini';
        $emploi->classe_nom = $emploi->classe->nom ?? 'Classe non définie';
        $emploi->type_label = $this->getTypeLabel($emploi->type);
        $emploi->type_class = $this->getTypeClass($emploi->type);
        $emploi->type_icon_path = $this->getTypeIconPath($emploi->type);
        $emploi->type_icon_color = $this->getTypeIconColor($emploi->type);

        return $emploi->toArray();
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

    private function isPast(string $jourSemaine): bool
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

    private function getTypeLabel(string $type): string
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

    private function getTypeClass(string $type): string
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

    private function getTypeIconPath(string $type): string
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

    private function getTypeIconColor(string $type): string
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
}
