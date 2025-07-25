<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Seance;
use App\Models\EmploiDuTemps;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EtudiantController extends Controller
{
    public function dashboard()
    {
        \Log::info('Début de EtudiantController::dashboard');
        $etudiant = Auth::user();
        \Log::info('Utilisateur connecté: ' . ($etudiant ? $etudiant->toJson() : 'Aucun utilisateur'));

        // Récupérer l'ID de la classe de l'étudiant
        $classeIds = $etudiant->classes()->pluck('classes.id');
        \Log::info('Classe IDs: ' . $classeIds->toJson());

        if ($classeIds->isEmpty()) {
            \Log::warning('Aucune classe assignée à l\'étudiant ID: ' . $etudiant->id);
            return view('etudiant.dashboard', [
                'seancesThisWeek' => collect(),
                'seancesUpcoming' => collect(),
                'emploisParClasse' => [],
                'joursSemaine' => ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'],
                'error' => 'Aucune classe assignée. Veuillez contacter votre coordinateur.'
            ]);
        }

        // Séances de la semaine en cours
        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();
        $seancesThisWeek = Seance::with(['module', 'enseignant', 'classe'])
            ->whereIn('classe_id', $classeIds)
            ->whereBetween('date_debut', [$startOfWeek, $endOfWeek])
            ->where('etat', 'planifie')
            ->orderBy('date_debut')
            ->get();
        \Log::info('Séances cette semaine: ' . $seancesThisWeek->toJson());

        // Séances futures (après la semaine en cours)
        $seancesUpcoming = Seance::with(['module', 'enseignant', 'classe'])
            ->whereIn('classe_id', $classeIds)
            ->where('date_debut', '>', $endOfWeek)
            ->where('etat', 'planifie')
            ->orderBy('date_debut')
            ->take(10)
            ->get();
        \Log::info('Séances futures: ' . $seancesUpcoming->toJson());

        // Emplois du temps publiés pour la classe de l'étudiant
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
        $emploisParClasse = [];
        foreach ($classeIds as $classeId) {
            $classe = \App\Models\Classe::find($classeId);
            $emplois = EmploiDuTemps::with(['module', 'enseignant'])
                ->where('classe_id', $classeId)
                ->where('est_publie', true)
                ->where('est_actif', true)
                ->where('date_debut_semaine', '<=', $endOfWeek)
                ->where('date_fin_semaine', '>=', $startOfWeek)
                ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
                ->orderBy('heure_debut')
                ->get()
                ->groupBy('jour_semaine');

            $emploisParClasse[$classeId] = [
                'classe' => $classe,
                'emplois' => $emplois
            ];
        }
        \Log::info('Emplois du temps: ' . json_encode($emploisParClasse));

        return view('etudiant.dashboard', compact('seancesThisWeek', 'seancesUpcoming', 'emploisParClasse', 'joursSemaine'));
    }

    public function mesAbsences()
    {
        $etudiant = Auth::user();
        $absences = $etudiant->presencesEtudiant()
            ->where('statut', 'absent')
            ->with(['seance.module', 'justification'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function($presence) {
                return $presence->created_at->format('Y-m');
            });

        return view('etudiant.absences', compact('absences'));
    }

    public function statistiques()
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
            $module['note'] = min(20, ($module['present'] / $module['total']) * 20);
        }

        // Récupérer les alertes de présence à risque pour l'étudiant
        $alertes = app(\App\Services\AlerteService::class)->getAlertesEtudiant($etudiant->id);

        return view('etudiant.statistiques', compact('tauxGlobal', 'statsModules', 'alertes'));
    }
}
