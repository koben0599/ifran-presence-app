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
        $seances = $seances->map(function ($seance) use ($periode, $now) {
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

            return $seance;
        });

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



        $lundi = $request->input('semaine') ? \Carbon\Carbon::parse($request->input('semaine'))->startOfWeek(1) : now()->startOfWeek(1);
        $vendredi = $lundi->copy()->endOfWeek(5);



        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
        $periodes = [
            'matin' => ['label' => 'Matin', 'heure_debut' => '09:00', 'heure_fin' => '12:00'],
            'apres_midi' => ['label' => 'Après-midi', 'heure_debut' => '14:00', 'heure_fin' => '17:00'],
        ];

        $emploisParClasse = [];
        foreach ($classes as $classe) {
            // Mapping des jours anglais vers français
            $jourMapping = [
                'Monday' => 'lundi',
                'Tuesday' => 'mardi',
                'Wednesday' => 'mercredi',
                'Thursday' => 'jeudi',
                'Friday' => 'vendredi',
                'Saturday' => 'samedi',
                'Sunday' => 'dimanche'
            ];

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
                // Temporairement : voir tous les emplois publiés
                ->get();



            // Remplir avec les emplois existants
            foreach ($emplois as $emploi) {
                $jourSemaine = $emploi->jour_semaine;
                $heure = $emploi->heure_debut;

                \Log::info('Traitement emploi:', [
                    'emploi_id' => $emploi->id,
                    'module' => $emploi->module->nom ?? 'N/A',
                    'jour_semaine' => $jourSemaine,
                    'heure_debut' => $heure,
                    'jour_existe' => isset($emploisOrganises[$jourSemaine]),
                    'emplois_organises_keys' => array_keys($emploisOrganises)
                ]);

                // Déterminer la période selon les créneaux fixes
                $periodeKey = null;
                if ($heure >= '09:00' && $heure < '12:00') {
                    $periodeKey = 'matin';
                } elseif ($heure >= '14:00' && $heure < '17:00') {
                    $periodeKey = 'apres_midi';
                }

                \Log::info('Analyse période:', [
                    'heure' => $heure,
                    'periodeKey' => $periodeKey,
                    'condition_matin' => ($heure >= '09:00' && $heure < '12:00'),
                    'condition_apres_midi' => ($heure >= '14:00' && $heure < '17:00')
                ]);

                // Ajouter l'emploi s'il correspond à un créneau fixe
                if ($periodeKey && isset($emploisOrganises[$jourSemaine][$periodeKey])) {
                    $emploisOrganises[$jourSemaine][$periodeKey]->push($emploi);
                    \Log::info('Emploi ajouté au créneau:', [
                        'jour' => $jourSemaine,
                        'periode' => $periodeKey,
                        'emplois_count' => $emploisOrganises[$jourSemaine][$periodeKey]->count()
                    ]);
                } else {
                    \Log::info('Emploi non ajouté:', [
                        'periodeKey' => $periodeKey,
                        'jour_existe' => isset($emploisOrganises[$jourSemaine]),
                        'periode_existe' => isset($emploisOrganises[$jourSemaine][$periodeKey])
                    ]);
                }
            }

            $emploisParClasse[$classe->id] = [
                'classe' => $classe,
                'emplois' => $emploisOrganises,
                'emplois_data' => $emplois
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

    /**
     * Créer une séance à partir d'un emploi du temps
     */
    public function creerSeanceFromEmploi(Request $request, \App\Models\EmploiDuTemps $emploi)
    {
        // Vérifier que le coordinateur a accès à cette classe
        $classeIds = auth()->user()->classes()->pluck('classes.id');
        if (!in_array($emploi->classe_id, $classeIds->toArray())) {
            return redirect()->back()->with('error', 'Accès non autorisé');
        }

        // Vérifier que c'est un type géré par le coordinateur
        if (!in_array($emploi->type, ['elearning', 'workshop'])) {
            return redirect()->back()->with('error', 'Vous ne pouvez créer des séances que pour les types e-learning et workshop');
        }

        // Calculer la date de la séance basée sur le jour de la semaine
        $dateSeance = now()->startOfWeek(1); // Lundi
        $joursSemaine = ['lundi' => 1, 'mardi' => 2, 'mercredi' => 3, 'jeudi' => 4, 'vendredi' => 5];
        $jourOffset = $joursSemaine[$emploi->jour_semaine] ?? 1;
        $dateSeance->addDays($jourOffset - 1);

        // Créer la date de début et fin
        $dateDebut = $dateSeance->copy()->setTimeFromTimeString($emploi->heure_debut);
        $dateFin = $dateSeance->copy()->setTimeFromTimeString($emploi->heure_fin);

        // Créer la séance
        $seance = Seance::create([
            'module_id' => $emploi->module_id,
            'classe_id' => $emploi->classe_id,
            'enseignant_id' => $emploi->enseignant_id,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
            'type' => $emploi->type,
            'salle' => $emploi->salle,
            'etat' => 'planifie'
        ]);

        return redirect()->route('coordinateur.seances.presences', $seance)
            ->with('success', 'Séance créée avec succès. Vous pouvez maintenant saisir les présences.');
    }
}
