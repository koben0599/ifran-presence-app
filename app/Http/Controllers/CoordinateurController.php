<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seance;
use App\Models\Presence;
use App\Models\Module;
use App\Models\Classe;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\EmploiDuTemps; // Added this import
use Carbon\Carbon;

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

        if ($request->filled('search')) {
            $term = strtolower($request->search);
            $seancesQuery->where(function ($q) use ($term) {
                $q->whereHas('module', function ($qq) use ($term) {
                    $qq->whereRaw('LOWER(nom) LIKE ?', ['%' . $term . '%'])
                       ->orWhereRaw('LOWER(code) LIKE ?', ['%' . $term . '%']);
                })
                ->orWhereHas('classe', function ($qq) use ($term) {
                    $qq->whereRaw('LOWER(nom) LIKE ?', ['%' . $term . '%']);
                })
                ->orWhereHas('enseignant', function ($qq) use ($term) {
                    $qq->whereRaw('LOWER(prenom) LIKE ?', ['%' . $term . '%'])
                       ->orWhereRaw('LOWER(nom) LIKE ?', ['%' . $term . '%']);
                })
                ->orWhereRaw('LOWER(type) LIKE ?', ['%' . $term . '%']);
            });
        }

        $seances = $seancesQuery->orderBy('date_debut', 'asc')->get();

        // Préparer les indicateurs pour la vue (évite la logique dans Blade)
        $seances = $this->prepareSeancesForView($seances, $periode, $now);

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

        // Préparer les messages de statut
        $messages = [];
        if (session('success')) {
            $messages[] = ['type' => 'success', 'content' => session('success')];
        }
        if (session('error')) {
            $messages[] = ['type' => 'error', 'content' => session('error')];
        }

        // Préparer les onglets de période
        $periodTabs = [
            [
                'label' => 'À venir',
                'url' => '?periode=avenir' . (request('classe') ? '&classe='.request('classe') : '') . (request('type') ? '&type='.request('type') : '') . (request('date') ? '&date='.request('date') : ''),
                'active' => $periode === 'avenir'
            ],
            [
                'label' => 'En cours',
                'url' => '?periode=en_cours' . (request('classe') ? '&classe='.request('classe') : '') . (request('type') ? '&type='.request('type') : '') . (request('date') ? '&date='.request('date') : ''),
                'active' => $periode === 'en_cours'
            ],
            [
                'label' => 'Précédentes',
                'url' => '?periode=precedent' . (request('classe') ? '&classe='.request('classe') : '') . (request('type') ? '&type='.request('type') : '') . (request('date') ? '&date='.request('date') : ''),
                'active' => $periode === 'precedent'
            ]
        ];

        // Préparer le titre de la période
        $periodTitle = match ($periode) {
            'avenir' => 'Séances à venir',
            'en_cours' => 'Séances en cours',
            'precedent' => 'Séances précédentes',
            default => 'Séances'
        };

        // Préparer les filtres
        $classes = auth()->user()->classes;
        $selectedClasse = request('classe');
        $selectedType = request('type');
        $selectedDate = request('date');
        $selectedSearch = request('search');

        return view('coordinateur.index', compact('seances', 'seancesThisWeek', 'absencesNonJustifiees', 'tauxPresence', 'periode', 'messages', 'periodTabs', 'periodTitle', 'classes', 'selectedClasse', 'selectedType', 'selectedDate', 'selectedSearch'));
    }

    /**
     * Obtenir la classe CSS pour le statut
     */
    private function getStatusClass($etat, $isToday, $expiree)
    {
        if ($etat === 'À venir') {
            return 'bg-blue-100 text-blue-700 animate-pulse';
        } elseif ($etat === 'En cours') {
            return 'bg-green-100 text-green-700 animate-pulse';
        } elseif ($etat === 'Précédente' && !$expiree) {
            return 'bg-gray-100 text-gray-700';
        } elseif ($expiree) {
            return 'bg-red-100 text-red-700 animate-fade-in';
        }
        return 'bg-gray-100 text-gray-700';
    }

    /**
     * Obtenir le label pour le type
     */
    private function getTypeLabel($type)
    {
        $types = [
            'presentiel' => 'Présentiel',
            'elearning' => 'E-learning',
            'workshop' => 'Workshop'
        ];
        return $types[$type] ?? ucfirst($type);
    }

    /**
     * Obtenir la classe CSS pour le type
     */
    private function getTypeClass($type)
    {
        $classes = [
            'presentiel' => 'bg-green-100 text-green-700',
            'elearning' => 'bg-blue-100 text-blue-700',
            'workshop' => 'bg-orange-100 text-orange-700'
        ];
        return $classes[$type] ?? 'bg-gray-100 text-gray-700';
    }

    /**
     * Obtenir le type d'action
     */
    private function getActionType($seance)
    {
        if ($seance->presence_saisie) {
            return 'voir';
        } elseif ($seance->saisie_possible && $seance->can_saisir) {
            return 'saisir';
        }
        return 'none';
    }

    /**
     * Obtenir le label d'action
     */
    private function getActionLabel($seance)
    {
        if ($seance->presence_saisie) {
            return 'Voir';
        } elseif ($seance->saisie_possible && $seance->can_saisir) {
            return 'Saisir présence';
        } elseif ($seance->type === 'presentiel') {
            return 'Saisie réservée à l’enseignant';
        } elseif ($seance->expiree) {
            return 'Saisie expirée';
        }
        return 'Aucune action';
    }

    /**
     * Préparer les séances pour la vue
     */
    private function prepareSeancesForView($seances, $periode, $now)
    {
        return $seances->map(function ($seance) use ($periode, $now) {
            $debut = \Carbon\Carbon::parse($seance->date_debut);
            $fin = \Carbon\Carbon::parse($seance->date_fin);

            $etat = '';
            $saisiePossible = false;
            if ($periode === 'avenir') {
                $etat = 'À venir';
            } elseif ($periode === 'en_cours') {
                $etat = 'En cours';
                $saisiePossible = true;
            } elseif ($periode === 'precedent') {
                $etat = 'Précédente';
                if ($now->diffInDays($debut, false) <= 14 && $now->greaterThan($fin)) {
                    $saisiePossible = true;
                }
            }

            $seance->setAttribute('etat', $etat);
            $seance->setAttribute('saisie_possible', $saisiePossible);
            $seance->setAttribute('expiree', ($periode === 'precedent' && $now->diffInDays($debut, false) > 14));
            $seance->setAttribute('is_today', $debut->isToday());
            $seance->setAttribute('presence_saisie', $seance->presences && $seance->presences->count() > 0);
            $seance->setAttribute('can_saisir', in_array($seance->type, ['elearning', 'workshop']));

            // Ajouter les attributs pour la vue
            $seance->setAttribute('status_label', $etat);
            $seance->setAttribute('status_class', $this->getStatusClass($etat, $seance->is_today, $seance->expiree));
            $seance->setAttribute('module_nom', $seance->module->nom ?? '-');
            $seance->setAttribute('classe_nom', $seance->classe->nom ?? '-');
            $seance->setAttribute('date_formatee', $debut->format('d/m/Y H:i'));
            $seance->setAttribute('type_label', $this->getTypeLabel($seance->type));
            $seance->setAttribute('type_class', $this->getTypeClass($seance->type));
            $seance->setAttribute('enseignant_nom', $seance->enseignant->prenom ?? '-' . ' ' . $seance->enseignant->nom ?? '');
            $seance->setAttribute('action_type', $this->getActionType($seance));
            $seance->setAttribute('action_label', $this->getActionLabel($seance));

            return $seance;
        });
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
        // Charger la séance avec la classe et ses étudiants
        $seance->load(['classe.etudiants', 'module']);

        $etudiants = collect();
        if ($seance->classe) {
            // Utiliser la relation many-to-many pour récupérer tous les étudiants
            $etudiants = $seance->classe->etudiants()->where('role', 'etudiant')->get();

            // Debug pour diagnostiquer le problème
            \Log::info('DEBUG COORDINATEUR SAISIE PRESENCE', [
                'seance_id' => $seance->id,
                'classe_id' => $seance->classe->id,
                'classe_nom' => $seance->classe->nom,
                'etudiants_count' => $etudiants->count(),
                'etudiants_ids' => $etudiants->pluck('id')->toArray(),
            ]);

            // Si aucun étudiant trouvé via la relation, essayer via classe_id
            if ($etudiants->isEmpty()) {
                $etudiants = \App\Models\User::where('role', 'etudiant')
                    ->where('classe_id', $seance->classe->id)
                    ->get();

                \Log::info('DEBUG COORDINATEUR SAISIE PRESENCE - Fallback', [
                    'etudiants_via_classe_id_count' => $etudiants->count(),
                ]);
            }
        }

        return view('coordinateur.saisir-presence-seance', compact('seance', 'etudiants'));
    }

    /**
     * Afficher la liste des absences
     */
    public function absences()
    {
        $classeIds = auth()->user()->classes()->pluck('classes.id');

        $absences = Presence::with(['etudiant', 'seance.module', 'seance'])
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

        // Créer la justification
        $justificationData = [
            'presence_id' => $presence->id,
            'coordinateur_id' => Auth::id(),
            'raison' => $request->motif,
        ];

        if ($request->hasFile('piece_jointe')) {
            $path = $request->file('piece_jointe')->store('justifications', 'public');
            $justificationData['fichier_justificatif'] = $path;
        }

        \App\Models\Justification::create($justificationData);

        // Mettre à jour la présence
        $presence->update(['justifie' => true]);

        return redirect()->route('coordinateur.absences')
            ->with('success', 'Absence justifiée avec succès.');
    }

    /**
     * Statistiques des présences
     */
    public function statistiques(Request $request)
{
    $user = auth()->user();
    $classeIds = $user->classes()->pluck('classes.id');

    // Paramètres de filtrage
    $semaine = $request->input('semaine', now()->startOfWeek()->format('Y-m-d'));
    $lundi = Carbon::parse($semaine)->startOfWeek();
    $vendredi = $lundi->copy()->endOfWeek();

    // Statistiques des séances
    $totalSeances = Seance::whereIn('classe_id', $classeIds)
        ->whereBetween('date_debut', [$lundi, $vendredi])
        ->count();

    $absencesNonJustifiees = Presence::where('statut', 'absent')
        ->whereIn('seance_id', function ($query) use ($classeIds, $lundi, $vendredi) {
            $query->select('id')
                  ->from('seances')
                  ->whereIn('classe_id', $classeIds)
                  ->whereBetween('date_debut', [$lundi, $vendredi]);
        })
        ->whereDoesntHave('justification')
        ->count();

    $totalCours = Seance::whereIn('classe_id', $classeIds)->count();
    $totalAbsences = Presence::where('statut', 'absent')
        ->whereIn('seance_id', function ($query) use ($classeIds) {
            $query->select('id')
                  ->from('seances')
                  ->whereIn('classe_id', $classeIds);
        })
        ->count();

    $classes = Classe::whereIn('id', $classeIds)->get();

    // Données pour le graphique des taux de présence par étudiant
    $etudiants = User::where('role', 'etudiant')
        ->whereIn('id', function ($query) use ($classeIds) {
            $query->select('user_id')
                  ->from('classe_user')
                  ->whereIn('classe_id', $classeIds);
        })
        ->get();

    $labelsEtudiants = [];
    $dataEtudiants = [];
    $bgColorsEtudiants = [];
    $borderColorsEtudiants = [];

    foreach ($etudiants as $etudiant) {
        $presences = Presence::where('etudiant_id', $etudiant->id)
            ->whereIn('seance_id', function ($query) use ($classeIds, $lundi, $vendredi) {
                $query->select('id')
                      ->from('seances')
                      ->whereIn('classe_id', $classeIds)
                      ->whereBetween('date_debut', [$lundi, $vendredi]);
            })
            ->get();

        $totalPresences = $presences->count();
        $presencesPresent = $presences->where('statut', 'present')->count();
        $tauxPresence = $totalPresences > 0 ? ($presencesPresent / $totalPresences) * 100 : 0;

        $labelsEtudiants[] = $etudiant->nom . ' ' . $etudiant->prenom;
        $dataEtudiants[] = round($tauxPresence, 2);
        $bgColorsEtudiants[] = 'rgba(54, 162, 235, 0.6)';
        $borderColorsEtudiants[] = 'rgba(54, 162, 235, 1)';
    }

    // Données pour le graphique des taux de présence par classe
    $labelsClasses = [];
    $dataClasses = [];
    $bgColorsClasses = [
        'rgba(34, 197, 94, 0.8)',
        'rgba(59, 130, 246, 0.8)',
        'rgba(245, 158, 11, 0.8)',
        'rgba(239, 68, 68, 0.8)',
        'rgba(168, 85, 247, 0.8)',
        'rgba(236, 72, 153, 0.8)'
    ];
    $borderColorsClasses = [
        'rgba(34, 197, 94, 1)',
        'rgba(59, 130, 246, 1)',
        'rgba(245, 158, 11, 1)',
        'rgba(239, 68, 68, 1)',
        'rgba(168, 85, 247, 1)',
        'rgba(236, 72, 153, 1)'
    ];

    foreach ($classes as $classe) {
        $seancesClasse = Seance::where('classe_id', $classe->id)
            ->whereBetween('date_debut', [$lundi, $vendredi])
            ->pluck('id');

        $presencesClasse = Presence::whereIn('seance_id', $seancesClasse)->get();
        $totalPresencesClasse = $presencesClasse->count();
        $presencesPresentClasse = $presencesClasse->where('statut', 'present')->count();
        $tauxPresenceClasse = $totalPresencesClasse > 0 ? ($presencesPresentClasse / $totalPresencesClasse) * 100 : 0;

        $labelsClasses[] = $classe->nom;
        $dataClasses[] = round($tauxPresenceClasse, 2);
    }

    return view('coordinateur.statistiques', compact(
        'totalSeances',
        'absencesNonJustifiees',
        'totalCours',
        'totalAbsences',
        'classes',
        'lundi',
        'vendredi',
        'labelsEtudiants',
        'dataEtudiants',
        'bgColorsEtudiants',
        'borderColorsEtudiants',
        'labelsClasses',
        'dataClasses',
        'bgColorsClasses',
        'borderColorsClasses'
    ));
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
     * Afficher les classes dont le coordinateur est responsable
     */
    public function mesClasses()
    {
        $user = auth()->user();
        $classes = $user->classes()->with(['etudiants' => function($query) {
            $query->where('role', 'etudiant');
        }])->get();

        // Statistiques par classe
        $statsParClasse = [];
        foreach ($classes as $classe) {
            $totalEtudiants = $classe->etudiants->count();
            $seancesCetteSemaine = Seance::where('classe_id', $classe->id)
                ->whereBetween('date_debut', [now()->startOfWeek(), now()->endOfWeek()])
                ->count();
            $absencesNonJustifiees = Presence::where('statut', 'absent')
                ->where('justifie', false)
                ->whereHas('seance', function ($query) use ($classe) {
                    $query->where('classe_id', $classe->id);
                })->count();

            $statsParClasse[$classe->id] = [
                'total_etudiants' => $totalEtudiants,
                'seances_semaine' => $seancesCetteSemaine,
                'absences_non_justifiees' => $absencesNonJustifiees
            ];
        }

        return view('coordinateur.mes-classes', compact('classes', 'statsParClasse'));
    }

    /**
     * Afficher le planning hebdomadaire des classes gérées par le coordinateur
     */
    public function emploisSemaine(Request $request)
    {
        $user = auth()->user();
        $classes = $user->classes;
        $coordinateurClasseIds = $user->classes()->pluck('classes.id')->toArray();

        $lundi = $request->input('semaine') ? \Carbon\Carbon::parse($request->input('semaine'))->startOfWeek(1) : now()->startOfWeek(1);
        $vendredi = $lundi->copy()->endOfWeek(5);

        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
        $periodes = [
            'matin' => ['label' => 'Matin', 'heure_debut' => '09:00', 'heure_fin' => '12:00'],
            'apres_midi' => ['label' => 'Après-midi', 'heure_debut' => '14:00', 'heure_fin' => '17:00'],
        ];

        $emploisParClasse = [];
        foreach ($classes as $classe) {
            // Initialiser la structure pour cette classe
            $emploisOrganises = [];

            // Initialiser tous les jours et périodes
            foreach (['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'] as $jour) {
                $emploisOrganises[$jour] = [
                    'matin' => collect(),
                    'apres_midi' => collect()
                ];
            }

            // Récupérer les emplois du temps pour cette classe et cette semaine
            $emplois = EmploiDuTemps::with(['module', 'enseignant'])
                ->where('classe_id', $classe->id)
                ->where('est_publie', true)
                ->get();

            // Remplir avec les emplois existants
            foreach ($emplois as $emploi) {
                $jourSemaine = $emploi->jour_semaine;
                $heure = $emploi->heure_debut;

                // Déterminer la période selon les créneaux fixes
                $periodeKey = null;
                if ($heure >= '09:00' && $heure < '12:00') {
                    $periodeKey = 'matin';
                } elseif ($heure >= '14:00' && $heure < '17:00') {
                    $periodeKey = 'apres_midi';
                }

                // Ajouter l'emploi s'il correspond à un créneau fixe
                if ($periodeKey && isset($emploisOrganises[$jourSemaine][$periodeKey])) {
                    $emploi->peutModifier = in_array($emploi->classe_id, $coordinateurClasseIds);
                    $emploisOrganises[$jourSemaine][$periodeKey]->push($emploi);
                }
            }

            $emploisParClasse[$classe->id] = [
                'classe' => $classe,
                'emplois' => $emploisOrganises,
            ];
        }

        return view('coordinateur.emplois-semaine', compact('emploisParClasse', 'joursSemaine', 'periodes', 'lundi', 'vendredi', 'classes'));
    }

    /**
     * Afficher une séance spécifique
     */
    public function show(Seance $seance)
    {
        // Vérifier que le coordinateur a accès à cette séance
        $classeIds = auth()->user()->classes()->pluck('classes.id');
        if (!in_array($seance->classe_id, $classeIds->toArray())) {
            abort(403, 'Accès non autorisé à cette séance.');
        }

        $seance->load(['module', 'enseignant', 'classe', 'presences.etudiant']);

        return view('coordinateur.seances.show', compact('seance'));
    }

    /**
     * Afficher toutes les présences de la classe pour le coordinateur
     */
    public function presencesClasse(Request $request)
    {
        $classeIds = auth()->user()->classes()->pluck('classes.id');

        // Récupérer la classe sélectionnée ou la première
        $classeSelectionnee = null;
        if ($request->filled('classe_id')) {
            $classeSelectionnee = Classe::find($request->classe_id);
        } else {
            $classeSelectionnee = Classe::whereIn('id', $classeIds)->first();
        }

        if (!$classeSelectionnee) {
            return redirect()->back()->with('error', 'Aucune classe trouvée');
        }

        // Récupérer toutes les séances de la classe avec les présences
        $seances = Seance::with(['module', 'enseignant', 'presences.etudiant'])
            ->where('classe_id', $classeSelectionnee->id)
            ->orderBy('date_debut', 'desc')
            ->get();

        // Statistiques
        $totalSeances = $seances->count();
        $totalPresences = $seances->sum(function($seance) {
            return $seance->presences->count();
        });
        $totalPresents = $seances->sum(function($seance) {
            return $seance->presences->where('statut', 'present')->count();
        });
        $totalAbsents = $seances->sum(function($seance) {
            return $seance->presences->where('statut', 'absent')->count();
        });
        $totalRetards = $seances->sum(function($seance) {
            return $seance->presences->where('statut', 'retard')->count();
        });

        $tauxPresence = $totalPresences > 0 ? round(($totalPresents / $totalPresences) * 100, 2) : 0;

        // Classes disponibles pour le coordinateur
        $classes = Classe::whereIn('id', $classeIds)->get();

        return view('coordinateur.presences-classe', compact(
            'seances',
            'classeSelectionnee',
            'classes',
            'totalSeances',
            'totalPresences',
            'totalPresents',
            'totalAbsents',
            'totalRetards',
            'tauxPresence'
        ));
    }

    /**
     * Modifier une présence spécifique
     */
    public function modifierPresence(Request $request, Presence $presence)
    {
        // Vérifier que le coordinateur a accès à cette classe
        $classeIds = auth()->user()->classes()->pluck('classes.id');
        $seance = $presence->seance;

        if (!in_array($seance->classe_id, $classeIds->toArray())) {
            return redirect()->back()->with('error', 'Accès non autorisé');
        }

        $request->validate([
            'statut' => 'required|in:present,absent,retard,justifie'
        ]);

        $presence->update([
            'statut' => $request->statut,
            'commentaire' => $request->commentaire
        ]);

        return redirect()->back()->with('success', 'Présence modifiée avec succès');
    }

    /**
     * Justifier une absence
     */
    public function justifierAbsenceCoordinateur(Request $request, Presence $presence)
    {
        // Vérifier que le coordinateur a accès à cette classe
        $classeIds = auth()->user()->classes()->pluck('classes.id');
        $seance = $presence->seance;

        if (!in_array($seance->classe_id, $classeIds->toArray())) {
            return redirect()->back()->with('error', 'Accès non autorisé');
        }

        $request->validate([
            'raison' => 'required|string|max:255',
            'commentaire' => 'nullable|string|max:500'
        ]);

        // Créer ou mettre à jour la justification
        $presence->justification()->updateOrCreate(
            ['presence_id' => $presence->id],
            [
                'raison' => $request->raison,
                'commentaire' => $request->commentaire,
                'statut' => 'approuvee',
                'approuve_par' => auth()->id(),
                'date_approbation' => now()
            ]
        );

        return redirect()->back()->with('success', 'Absence justifiée avec succès');
    }




}
