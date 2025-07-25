<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seance;
use App\Models\Presence;
use App\Models\Module;
use App\Models\Classe;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CoordinateurController extends Controller
{
    /**
     * Appliquer les middlewares pour authentification et restriction au rôle coordinateur
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('coordinateur');
    }

    /**
     * Afficher le tableau de bord du coordinateur
     */
    public function dashboard(Request $request)
    {
        $classeIds = auth()->user()->classes()->pluck('classes.id');

        $periode = $request->input('periode', 'avenir');
        $now = now();

        $seancesQuery = Seance::with(['module', 'enseignant', 'classe'])
            ->whereIn('classe_id', $classeIds);

        // Filtre période corrigé
        if ($periode === 'avenir') {
            $seancesQuery->where('date_debut', '>', $now);
        } elseif ($periode === 'en_cours') {
            $seancesQuery->where('date_debut', '<=', $now)->where('date_fin', '>=', $now);
        } elseif ($periode === 'precedent') {
            $seancesQuery->where('date_fin', '<', $now);
        }

        // Filtres supplémentaires
        if ($request->filled('classe')) {
            $seancesQuery->where('classe_id', $request->classe);
        }
        if ($request->filled('type')) {
            $seancesQuery->where('type', $request->type);
        }
        if ($request->filled('date')) {
            $seancesQuery->whereDate('date_debut', $request->date);
        }

        $seances = $seancesQuery->orderBy('date_debut', 'asc')->get();

        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();
        $seancesThisWeek = Seance::whereBetween('date_debut', [$startOfWeek, $endOfWeek])
            ->whereIn('classe_id', $classeIds)
            ->count();

        $absencesNonJustifiees = Presence::where('statut', 'absent')
            ->whereDoesntHave('justification')
            ->whereHas('seance', function ($query) use ($classeIds) {
                $query->whereIn('classe_id', $classeIds);
            })
            ->count();

        $totalSeances = Seance::whereIn('classe_id', $classeIds)->count();
        $totalAbsences = Presence::where('statut', 'absent')
            ->whereHas('seance', function ($query) use ($classeIds) {
                $query->whereIn('classe_id', $classeIds);
            })
            ->count();
        $tauxPresence = $totalSeances > 0 ? (($totalSeances - $totalAbsences) / $totalSeances) * 100 : 100;

        return view('coordinateur.index', compact('seances', 'seancesThisWeek', 'absencesNonJustifiees', 'tauxPresence', 'periode'));
    }

    /**
     * Afficher les séances e-learning pour saisir les présences
     */
    public function saisirPresencesLearning()
    {
        $classeIds = auth()->user()->classes()->pluck('classes.id');

        $seances = Seance::with(['module', 'classe.etudiants'])
            ->whereIn('classe_id', $classeIds)
            ->where('type', 'elearning')
            ->where('date_debut', '>=', now()->startOfWeek())
            ->where('date_debut', '<=', now()->endOfWeek())
            ->get();

        return view('coordinateur.saisir-presences-learning', compact('seances'));
    }

    /**
     * Afficher les séances workshop pour saisir les présences
     */
    public function saisirPresencesWorkshop()
    {
        $classeIds = auth()->user()->classes()->pluck('classes.id');

        $seances = Seance::with(['module', 'classe.etudiants'])
            ->whereIn('classe_id', $classeIds)
            ->where('type', 'workshop')
            ->where('date_debut', '>=', now()->startOfWeek())
            ->where('date_debut', '<=', now()->endOfWeek())
            ->get();

        return view('coordinateur.saisir-presences-workshop', compact('seances'));
    }

    /**
     * Afficher la saisie des présences pour une séance e-learning
     */
    public function saisirPresenceSeance(\App\Models\Seance $seance)
    {
        $seance->load('classe.etudiants', 'module');
        return view('coordinateur.saisir-presence-seance', compact('seance'));
    }

    /**
     * Afficher la liste des absences
     */
    public function absences()
    {
        $classeIds = auth()->user()->classes()->pluck('classes.id');

        $absences = Presence::with(['etudiant', 'seance.module'])
            ->where('statut', 'absent')
            ->whereHas('seance', function ($query) use ($classeIds) {
                $query->whereIn('classe_id', $classeIds);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $alertes = [];
        $user = auth()->user();
        if ($user->isCoordinateur()) {
            $classes = $user->classes ?? collect();
            if ($classes->count() > 0) {
                foreach ($classes as $classe) {
                    $alertes = array_merge($alertes, app(\App\Services\AlerteService::class)->getAlertesClasse($classe->id));
                }
            }
        }

        return view('coordinateur.absences', compact('absences', 'alertes'));
    }

    /**
     * Afficher le formulaire de création d'une séance
     */
    public function create()
    {
        $modules = Module::all();
        $enseignants = User::where('role', 'enseignant')->get();
        $classes = auth()->user()->classes()->get();

        return view('coordinateur.create', compact('modules', 'enseignants', 'classes'));
    }

    /**
     * Créer une nouvelle séance
     */
    public function store(Request $request)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'enseignant_id' => 'required|exists:users,id',
            'classe_id' => 'required|exists:classes,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'type' => 'required|in:presentiel,elearning,workshop',
            'salle' => 'nullable|string|max:255',
            'etat' => 'required|in:planifie,annule,reporte',
        ]);

        Seance::create($request->all());

        return redirect()->route('coordinateur.dashboard')
            ->with('success', 'Séance créée avec succès.');
    }

    /**
     * Afficher le formulaire de modification d'une séance
     */
    public function edit(Seance $seance)
    {
        $modules = Module::all();
        $enseignants = User::where('role', 'enseignant')->get();
        $classes = auth()->user()->classes()->get();

        return view('coordinateur.edit', compact('seance', 'modules', 'enseignants', 'classes'));
    }

    /**
     * Modifier une séance
     */
    public function update(Request $request, Seance $seance)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'enseignant_id' => 'required|exists:users,id',
            'classe_id' => 'required|exists:classes,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'type' => 'required|in:presentiel,elearning,workshop',
            'salle' => 'nullable|string|max:255',
            'etat' => 'required|in:planifie,annule,reporte',
        ]);

        $seance->update($request->all());

        return redirect()->route('coordinateur.dashboard')
            ->with('success', 'Séance modifiée avec succès.');
    }

    /**
     * Annuler une séance
     */
    public function annuler(Seance $seance)
    {
        $seance->update(['etat' => 'annule']);

        return redirect()->route('coordinateur.dashboard')
            ->with('success', 'Séance annulée avec succès.');
    }

    /**
     * Reporter une séance
     */
    public function reporter(Request $request, Seance $seance)
    {
        $request->validate([
            'nouvelle_date_debut' => 'required|date|after:today',
            'nouvelle_date_fin' => 'required|date|after:nouvelle_date_debut',
            'salle' => 'nullable|string|max:255',
        ]);

        $seance->update([
            'date_debut' => $request->nouvelle_date_debut,
            'date_fin' => $request->nouvelle_date_fin,
            'salle' => $request->salle,
            'etat' => 'reporte',
        ]);

        return redirect()->route('coordinateur.dashboard')
            ->with('success', 'Séance reportée avec succès.');
    }

    /**
     * Enregistrer les présences
     */
    public function enregistrerPresences(Request $request)
    {
        $request->validate([
            'seance_id' => 'required|exists:seances,id',
            'presences' => 'required|array',
            'presences.*.etudiant_id' => 'required|exists:users,id',
            'presences.*.statut' => 'required|in:present,absent,retard',
        ]);

        $seance = Seance::findOrFail($request->seance_id);
        $now = now();
        $dateDebut = \Carbon\Carbon::parse($seance->date_debut);
        if ($now->diffInDays($dateDebut) > 14) {
            return back()->with('error', 'La saisie n\'est plus modifiable (délai de 2 semaines dépassé).');
        }

        foreach ($request->presences as $presenceData) {
            Presence::updateOrCreate(
                [
                    'seance_id' => $request->seance_id,
                    'etudiant_id' => $presenceData['etudiant_id'],
                ],
                [
                    'statut' => $presenceData['statut'],
                    'coordinateur_id' => Auth::id(),
                ]
            );
        }

        return redirect()->route('coordinateur.seances.presences', $seance->id)
            ->with('success', 'Présences enregistrées avec succès.');
    }

    /**
     * Justifier une absence
     */
    public function justifierAbsence(Request $request, Presence $presence)
    {
        $request->validate([
            'motif' => 'required|string|max:500',
            'piece_jointe' => 'nullable|file|max:2048',
        ]);

        $presence->update([
            'justifie' => true,
            'motif_justification' => $request->motif,
            'coordinateur_id' => Auth::id(),
        ]);

        if ($request->hasFile('piece_jointe')) {
            $path = $request->file('piece_jointe')->store('justifications', 'public');
            $presence->update(['piece_jointe' => $path]);
        }

        return redirect()->route('coordinateur.absences')
            ->with('success', 'Absence justifiée avec succès.');
    }

    /**
     * Statistiques des présences
     */
    public function statistiques()
    {
        $classeIds = auth()->user()->classes()->pluck('classes.id');

        // Statistiques globales
        $stats = [
            'total_seances' => Seance::whereIn('classe_id', $classeIds)->count(),
            'seances_this_week' => Seance::whereIn('classe_id', $classeIds)
                ->whereBetween('date_debut', [now()->startOfWeek(), now()->endOfWeek()])
                ->count(),
            'taux_presence' => $this->calculerTauxPresence(),
            'absences_non_justifiees' => Presence::where('statut', 'absent')
                ->where('justifie', false)
                ->whereHas('seance', function ($query) use ($classeIds) {
                    $query->whereIn('classe_id', $classeIds);
                })->count(),
        ];

        // Taux de présence par étudiant
        $etudiants = \App\Models\User::whereHas('classes', function($q) use ($classeIds) {
            $q->whereIn('classes.id', $classeIds);
        })->where('role', 'etudiant')->get();
        $presencesParEtudiant = [];
        foreach ($etudiants as $etudiant) {
            $total = Presence::where('etudiant_id', $etudiant->id)
                ->whereHas('seance', function($q) use ($classeIds) {
                    $q->whereIn('classe_id', $classeIds);
                })->count();
            $present = Presence::where('etudiant_id', $etudiant->id)
                ->where('statut', 'present')
                ->whereHas('seance', function($q) use ($classeIds) {
                    $q->whereIn('classe_id', $classeIds);
                })->count();
            $taux = $total > 0 ? round(($present / $total) * 100, 2) : 0;
            $presencesParEtudiant[] = [
                'id' => $etudiant->id,
                'nom' => $etudiant->nom,
                'prenom' => $etudiant->prenom,
                'taux' => $taux,
            ];
        }
        // Trier par taux décroissant
        usort($presencesParEtudiant, function($a, $b) { return $b['taux'] <=> $a['taux']; });

        // Taux de présence par classe
        $classes = \App\Models\Classe::whereIn('id', $classeIds)->get();
        $presencesParClasse = [];
        foreach ($classes as $classe) {
            $total = Presence::whereHas('seance', function($q) use ($classe) {
                $q->where('classe_id', $classe->id);
            })->count();
            $present = Presence::where('statut', 'present')
                ->whereHas('seance', function($q) use ($classe) {
                    $q->where('classe_id', $classe->id);
                })->count();
            $taux = $total > 0 ? round(($present / $total) * 100, 2) : 0;
            $presencesParClasse[] = [
                'id' => $classe->id,
                'nom' => $classe->nom,
                'taux' => $taux,
            ];
        }

        // Volume de cours par type
        $types = ['presentiel', 'elearning', 'workshop'];
        $volumeCours = [];
        foreach ($types as $type) {
            $volumeCours[$type] = Seance::whereIn('classe_id', $classeIds)
                ->where('type', $type)
                ->count();
        }

        return view('coordinateur.statistiques', compact('stats', 'presencesParEtudiant', 'presencesParClasse', 'volumeCours'));
    }

    /**
     * Calculer le taux de présence global
     */
    private function calculerTauxPresence()
    {
        $classeIds = auth()->user()->classes()->pluck('classes.id');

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

    /**
     * Affiche le planning hebdomadaire des classes gérées par le coordinateur
     */
    public function emploisSemaine(Request $request)
    {
        $user = auth()->user();
        $classes = $user->classes;
        $lundi = $request->input('semaine') ? \Carbon\Carbon::parse($request->input('semaine'))->startOfWeek(1) : now()->startOfWeek(1);
        $vendredi = $lundi->copy()->endOfWeek(5);
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
        $periodes = [
            'matin' => ['label' => 'Matin', 'heure_debut' => '09:00', 'heure_fin' => '12:00'],
            'apres_midi' => ['label' => 'Après-midi', 'heure_debut' => '14:00', 'heure_fin' => '17:00'],
        ];
        $emploisParClasse = [];
        foreach ($classes as $classe) {
            $emplois =
                \App\Models\EmploiDuTemps::with(['module', 'enseignant'])
                ->where('classe_id', $classe->id)
                ->where('est_actif', true)
                ->where('est_publie', true)
                ->whereDate('date_debut_semaine', '<=', $lundi)
                ->whereDate('date_fin_semaine', '>=', $vendredi)
                ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
                ->orderBy('heure_debut')
                ->get()
                ->groupBy('jour_semaine');
            $emploisParClasse[$classe->id] = [
                'classe' => $classe,
                'emplois' => $emplois
            ];
        }
        return view('coordinateur.emplois-semaine', compact('emploisParClasse', 'joursSemaine', 'periodes', 'lundi', 'vendredi', 'classes'));
    }
}
