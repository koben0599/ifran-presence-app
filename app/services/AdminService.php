<?php

namespace App\Services;

use App\Models\User;
use App\Models\Classe;
use App\Models\Module;
use App\Models\EmploiDuTemps;
use App\Models\Presence;
use App\Models\Seance;
use App\Models\AnneeScolaire;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AdminService
{
    /**
     * Récupérer les statistiques du dashboard
     */
    public function getDashboardStats()
    {
        try {
            $stats = [
                'total_users' => User::count(),
                'total_classes' => Classe::count(),
                'total_modules' => Module::count(),
                'total_emplois' => EmploiDuTemps::count(),
                'total_presences' => Presence::count(),
                'total_seances' => Seance::count(),
            ];

            // Statistiques par rôle
            $roleStats = User::select('role', DB::raw('count(*) as count'))
                ->groupBy('role')
                ->pluck('count', 'role')
                ->toArray();

            $stats = array_merge($stats, [
                'admins' => $roleStats['admin'] ?? 0,
                'coordinateurs' => $roleStats['coordinateur'] ?? 0,
                'enseignants' => $roleStats['enseignant'] ?? 0,
                'etudiants' => $roleStats['etudiant'] ?? 0,
                'parents' => $roleStats['parent'] ?? 0,
            ]);

            return $stats;

        } catch (\Exception $e) {
            \Log::error('Erreur lors de la récupération des statistiques: ' . $e->getMessage());
            return $this->getDefaultStats();
        }
    }

    /**
     * Statistiques par défaut en cas d'erreur
     */
    private function getDefaultStats()
    {
        return [
            'total_users' => 0,
            'total_classes' => 0,
            'total_modules' => 0,
            'total_emplois' => 0,
            'total_presences' => 0,
            'total_seances' => 0,
            'admins' => 0,
            'coordinateurs' => 0,
            'enseignants' => 0,
            'etudiants' => 0,
            'parents' => 0,
        ];
    }

    /**
     * Récupérer les utilisateurs récents
     */
    public function getRecentUsers($limit = 5)
    {
        return User::latest()->take($limit)->get();
    }

    /**
     * Récupérer les présences par jour
     */
    public function getPresencesByDay($days = 7)
    {
        return Presence::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    /**
     * Récupérer le planning hebdomadaire
     */
    public function getPlanningHebdomadaire()
    {
        $lundi = Carbon::now()->startOfWeek(Carbon::MONDAY);
        $planning = [];
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];

        foreach ($joursSemaine as $jour) {
            $planning[$jour] = Seance::where('date_debut', '>=', $lundi->copy()->addDays(array_search($jour, $joursSemaine)))
                ->where('date_debut', '<', $lundi->copy()->addDays(array_search($jour, $joursSemaine) + 1))
                ->count();
        }

        return $planning;
    }
}
