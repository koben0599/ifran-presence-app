<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmploiDuTemps;
use App\Models\Module;
use App\Models\Classe;
use App\Models\Seance;
use App\Models\User;
use App\Services\SeanceGenerationService;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Services\EmploiDuTempsTableService;

class EmploiDuTempsController extends Controller
{
    /**
     * Affiche la liste des emplois du temps pour les coordinateurs/admins
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $classeId = $request->get('classe_id');
        $jour = $request->get('jour');
        $type = $request->get('type');
        $sort = $request->get('sort', 'jour_semaine');
        $direction = $request->get('direction', 'asc');

        // Récupération de toutes les semaines publiées (distinctes)
        $semainesPubliees = EmploiDuTemps::where('est_publie', true)
            ->orderByDesc('date_debut_semaine')
            ->get(['date_debut_semaine', 'date_fin_semaine'])
            ->unique('date_debut_semaine')
            ->values();

        // Gestion du paramètre GET 'semaine' (date_debut_semaine)
        $semaineParam = $request->get('semaine');
        if ($semaineParam) {
            $semaineDebut = Carbon::parse($semaineParam)->startOfWeek()->format('Y-m-d');
            $semaineFin = Carbon::parse($semaineParam)->endOfWeek()->format('Y-m-d');
        } else {
            // Par défaut : semaine la plus récente publiée
            $emploiSemaine = EmploiDuTemps::where('est_publie', true)
                ->orderByDesc('date_debut_semaine')
                ->first();
            $semaineDebut = $emploiSemaine ? Carbon::parse($emploiSemaine->date_debut_semaine)->startOfWeek()->format('Y-m-d') : null;
            $semaineFin = $emploiSemaine ? Carbon::parse($emploiSemaine->date_debut_semaine)->endOfWeek()->format('Y-m-d') : null;
        }

        $query = EmploiDuTemps::with(['module', 'enseignant', 'classe'])
            ->where('est_publie', true);

        // Filtrer par les classes du coordinateur si c'est un coordinateur
        if (auth()->user()->role === 'coordinateur') {
            $coordinateurClasseIds = $request->attributes->get('coordinateur_classe_ids', []);
            if (!empty($coordinateurClasseIds)) {
                $query->whereIn('classe_id', $coordinateurClasseIds);
            }
        }

        if ($classeId) {
            $query->where('classe_id', $classeId);
        }
        if ($jour) {
            $query->where('jour_semaine', $jour);
        }
        if ($type) {
            $query->where('type', $type);
        }
        if ($search) {
            $query->whereHas('module', function($q) use ($search) {
                $q->where('nom', 'like', "%$search%")
                  ->orWhere('code', 'like', "%$search%");
            });
        }
        // Filtrer par la semaine sélectionnée
        if ($semaineDebut && $semaineFin) {
            $query->whereDate('date_debut_semaine', $semaineDebut)
                  ->whereDate('date_fin_semaine', $semaineFin);
        }
        $emplois = $query->orderBy($sort, $direction)->paginate(10)->appends($request->all());

        // Filtrer les classes selon le rôle
        if (auth()->user()->role === 'coordinateur') {
            $coordinateurClasseIds = $request->attributes->get('coordinateur_classe_ids', []);
            $classes = Classe::whereIn('id', $coordinateurClasseIds)->get();
        } else {
            $classes = Classe::all();
        }

        $modules = Module::all();
        $enseignants = User::where('role', 'enseignant')->get();

        // Définir $joursSemaine et $types pour la vue
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
        $types = ['presentiel' => 'Présentiel', 'elearning' => 'E-learning', 'workshop' => 'Workshop'];

        $service = new EmploiDuTempsTableService();
        $periodes = EmploiDuTempsTableService::getDefaultPeriodes();

        // Construction de $emploisParClasse pour la vue (emplois publiés de la semaine sélectionnée)
        $emploisParClasse = [];
        $historiquesParClasse = [];
        if ($semaineDebut && $semaineFin) {
            foreach ($classes as $classe) {
                $emploisClasse = EmploiDuTemps::with(['module', 'enseignant'])
                    ->where('classe_id', $classe->id)
                    ->where('est_publie', true)
                    ->whereDate('date_debut_semaine', $semaineDebut)
                    ->whereDate('date_fin_semaine', $semaineFin)
                    ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
                    ->orderBy('heure_debut')
                    ->get();

                // Grouper les emplois par jour
                $emploisGroupes = collect();
                foreach ($joursSemaine as $j) {
                    $emploisGroupes[$j] = $emploisClasse->filter(function($emploi) use ($j) {
                        return $emploi->jour_semaine === $j;
                    });
                }

                $emploisParClasse[$classe->id] = [
                    'classe' => $classe,
                    'emplois' => $emploisGroupes,
                    'emploi_id' => optional($emploisClasse->first())->id,
                    'tableData' => $service->prepareTableData($emploisGroupes, $joursSemaine, $periodes, $classe->id, true),
                ];
            }
        }
        // Historique : tous les emplois publiés par classe, triés du plus récent au plus ancien
        foreach ($classes as $classe) {
            $historiquesParClasse[$classe->id] = EmploiDuTemps::with(['module', 'enseignant'])
                ->where('classe_id', $classe->id)
                ->where('est_publie', true)
                ->orderByDesc('date_debut_semaine')
                ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
                ->orderBy('heure_debut')
                ->get()
                ->groupBy(function($emploi) {
                    return $emploi->date_debut_semaine . '|' . $emploi->date_fin_semaine;
                });
        }

        // Résumé visuel par jour (nombre de cours affichés)
        $resumeSemaine = [];
        if ($semaineDebut) {
            foreach (['lundi','mardi','mercredi','jeudi','vendredi'] as $j) {
                $nbEmplois = collect($emploisParClasse)
                    ->flatMap(function($data) use ($j) {
                        return $data['emplois']->get($j, collect());
                    })
                    ->count();
                $jourMapping = ['lundi'=>1,'mardi'=>2,'mercredi'=>3,'jeudi'=>4,'vendredi'=>5];
                $jourNum = $jourMapping[$j];
                $dateJour = Carbon::parse($semaineDebut)->addDays($jourNum - 1);
                $nbSeances = Seance::where('date_debut', '>=', $dateJour->copy()->startOfDay())
                    ->where('date_debut', '<', $dateJour->copy()->endOfDay())
                    ->count();
                $resumeSemaine[$j] = $nbSeances > 0 ? $nbSeances : $nbEmplois;
            }
        }

        // Totaux et compte par classe
        $totalCoursToutesClasses = collect($emploisParClasse)
            ->flatMap(fn($d) => $d['emplois']->flatMap(fn($c) => $c))
            ->count();
        $emploisCountParClasse = [];
        foreach ($emploisParClasse as $cid => $data) {
            $emploisCountParClasse[$cid] = $data['emplois']->flatMap(fn($c) => $c)->count();
        }

        // Périodes formatées pour l'historique (évite @php dans la vue)
        $periodesFormatees = [];
        foreach ($historiquesParClasse as $cid => $groupes) {
            foreach ($groupes as $periode => $emploisGroup) {
                [$deb, $fin] = explode('|', $periode);
                $periodesFormatees[$cid][$periode] = [
                    'debut' => Carbon::parse($deb)->format('d/m/Y'),
                    'fin' => Carbon::parse($fin)->format('d/m/Y'),
                ];
            }
        }

        return view('admin.emplois.index', compact(
            'emplois', 'classes', 'modules', 'enseignants',
            'search', 'classeId', 'jour', 'type', 'sort', 'direction', 'semaineDebut', 'semaineFin',
            'emploisParClasse', 'historiquesParClasse', 'semainesPubliees', 'joursSemaine', 'types',
            'resumeSemaine', 'totalCoursToutesClasses', 'emploisCountParClasse', 'periodesFormatees'
        ));
    }

    /**
     * Affiche les détails d'un emploi du temps spécifique
     */
    public function show(EmploiDuTemps $emploi)
    {
        // Vérifier les permissions pour les coordinateurs
        if (auth()->user()->role === 'coordinateur') {
            $coordinateurClasseIds = request()->attributes->get('coordinateur_classe_ids', []);
            if (!in_array($emploi->classe_id, $coordinateurClasseIds)) {
                abort(403, 'Vous n\'avez pas le droit de consulter cet emploi du temps.');
            }
        }

        // Charger les relations
        $emploi->load(['module', 'enseignant', 'classe']);

        // Récupérer les séances associées à cet emploi
        $seances = Seance::where('module_id', $emploi->module_id)
            ->where('enseignant_id', $emploi->enseignant_id)
            ->where('classe_id', $emploi->classe_id)
            ->where('type', $emploi->type)
            ->whereBetween('date_debut', [
                $emploi->date_debut_semaine . ' ' . $emploi->heure_debut,
                $emploi->date_fin_semaine . ' ' . $emploi->heure_fin
            ])
            ->orderBy('date_debut')
            ->get();

        // Récupérer les emplois du temps de la même semaine et classe pour la navigation
        $emploisSemaine = EmploiDuTemps::where('classe_id', $emploi->classe_id)
            ->where('date_debut_semaine', $emploi->date_debut_semaine)
            ->where('date_fin_semaine', $emploi->date_fin_semaine)
            ->where('est_publie', true)
            ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
            ->orderBy('heure_debut')
            ->get();

        // Trouver l'emploi précédent et suivant
        $currentIndex = $emploisSemaine->search(function ($item) use ($emploi) {
            return $item->id === $emploi->id;
        });

        $emploiPrecedent = $currentIndex > 0 ? $emploisSemaine[$currentIndex - 1] : null;
        $emploiSuivant = $currentIndex < $emploisSemaine->count() - 1 ? $emploisSemaine[$currentIndex + 1] : null;

        // Statistiques
        $statistiques = [
            'total_seances' => $seances->count(),
            'seances_terminees' => $seances->where('etat', 'terminee')->count(),
            'seances_en_cours' => $seances->where('etat', 'en_cours')->count(),
            'seances_annulees' => $seances->where('etat', 'annulee')->count(),
            'seances_reportees' => $seances->where('etat', 'reportee')->count(),
        ];

        return view('admin.emplois.show', compact(
            'emploi',
            'seances',
            'emploisSemaine',
            'emploiPrecedent',
            'emploiSuivant',
            'statistiques'
        ));
    }

    /**
     * Affiche le formulaire de création d'emploi du temps
     */
    public function create(Request $request)
    {
        // Filtrer les classes selon le rôle
        if (auth()->user()->role === 'coordinateur') {
            $coordinateurClasseIds = request()->attributes->get('coordinateur_classe_ids', []);
            $classes = Classe::whereIn('id', $coordinateurClasseIds)->get();
        } else {
            $classes = Classe::all();
        }

        $modules = Module::all();
        $enseignants = User::where('role', 'enseignant')->get();
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
        $periodes = [
            'matin' => ['label' => 'Matin', 'heure_debut' => '09:00', 'heure_fin' => '12:00'],
            'apres_midi' => ['label' => 'Après-midi', 'heure_debut' => '14:00', 'heure_fin' => '17:00'],
        ];

        // Pré-remplissage
        $date_debut_semaine = $request->input('date_debut_semaine') ?? Carbon::now()->startOfWeek()->format('Y-m-d');
        $date_fin_semaine = $request->input('date_fin_semaine') ?? Carbon::now()->endOfWeek()->format('Y-m-d');
        $classe_id = $request->input('classe_id');

        // Création d'un seul créneau ?
        $isSingleSlot = $request->filled('jour_semaine') && $request->filled('heure_debut') && $request->filled('heure_fin');

        // Définir la route d'action selon le rôle
        if (auth()->user()->role === 'coordinateur') {
            $actionRoute = $isSingleSlot ? route('coordinateur.emplois.store') : route('coordinateur.emplois.store-semaine');
        } else {
            $actionRoute = $isSingleSlot ? route('admin.emplois.store') : route('admin.emplois.store-semaine');
        }

        // Pré-sélection classe
        $classePreselection = null;
        if ($classe_id) {
            $classePreselection = $classes->firstWhere('id', $classe_id);
        } elseif ($request->filled('classe_id')) {
            $classePreselection = $classes->firstWhere('id', $request->input('classe_id'));
        }

        // Pré-sélections horaires (si transmises)
        $jourPreselection = $request->input('jour_semaine');
        $heureDebutPreselection = $request->input('heure_debut');
        $heureFinPreselection = $request->input('heure_fin');

        // Utiliser une vue différente selon le rôle
        if (auth()->user()->role === 'coordinateur') {
            return view('coordinateur.emplois.create', compact(
                'classes', 'modules', 'enseignants', 'joursSemaine', 'periodes',
                'date_debut_semaine', 'date_fin_semaine', 'classe_id', 'classePreselection',
                'isSingleSlot', 'actionRoute', 'jourPreselection', 'heureDebutPreselection', 'heureFinPreselection'
            ));
        } else {
            return view('admin.emplois.create', compact(
                'classes', 'modules', 'enseignants', 'joursSemaine', 'periodes',
                'date_debut_semaine', 'date_fin_semaine', 'classe_id', 'classePreselection',
                'isSingleSlot', 'actionRoute', 'jourPreselection', 'heureDebutPreselection', 'heureFinPreselection'
            ));
        }
    }

    /**
     * Enregistre un nouvel emploi du temps
     */
    public function store(Request $request)
    {
        // Vérifier les permissions pour les coordinateurs
        if (auth()->user()->role === 'coordinateur') {
            $coordinateurClasseIds = request()->attributes->get('coordinateur_classe_ids', []);
            if (!in_array($request->classe_id, $coordinateurClasseIds)) {
                abort(403, 'Vous ne pouvez pas créer un emploi du temps pour une classe que vous ne gérez pas.');
            }
        }

        $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'module_id' => 'required|exists:modules,id',
            'enseignant_id' => 'required|exists:users,id',
            'jour_semaine' => 'required|in:lundi,mardi,mercredi,jeudi,vendredi',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'type' => 'required|in:presentiel,elearning,workshop',
            'salle' => 'required|string|max:255',
            'date_debut_semaine' => 'required|date',
            'date_fin_semaine' => 'required|date|after_or_equal:date_debut_semaine',
            'statut' => 'required|in:brouillon,planifie,publie',
            'commentaires' => 'nullable|string|max:1000',
            'notifier_enseignant' => 'boolean',
        ]);

        // Vérification de conflit d'enseignant
        $conflit = EmploiDuTemps::where('enseignant_id', $request->enseignant_id)
            ->where('jour_semaine', $request->jour_semaine)
            ->where('date_debut_semaine', $request->date_debut_semaine)
            ->where(function($q) use ($request) {
                $q->where(function($q2) use ($request) {
                    $q2->where('heure_debut', '<', $request->heure_fin)
                       ->where('heure_fin', '>', $request->heure_debut);
                });
            })
            ->exists();
        if ($conflit) {
            return back()->withErrors(['enseignant_id' => "Conflit d'horaire : cet enseignant a déjà un cours à ce créneau."])->withInput();
        }

        // Correction : utiliser la semaine affichée si transmise via l'URL
        $semaineAffichee = $request->input('semaine_affichee');
        if ($semaineAffichee) {
            $dateDebut = Carbon::parse($semaineAffichee)->startOfWeek()->format('Y-m-d');
            $dateFin = Carbon::parse($semaineAffichee)->endOfWeek()->format('Y-m-d');
        } else {
            // Fallback sur les dates saisies
            $dateDebut = Carbon::parse($request->date_debut_semaine)->startOfWeek()->format('Y-m-d');
            $dateFin = Carbon::parse($request->date_debut_semaine)->endOfWeek()->format('Y-m-d');
        }
        $semaineAnnee = Carbon::parse($dateDebut)->weekOfYear;

        // Préparer les données
        $data = $request->all();
        $data['date_debut_semaine'] = $dateDebut;
        $data['date_fin_semaine'] = $dateFin;
        $data['semaine_annee'] = $semaineAnnee;
        $data['est_actif'] = true;

        // Gérer le statut selon la sélection de l'utilisateur
        if ($request->statut === 'publie') {
            $data['est_publie'] = true;
            $data['date_publication'] = now();
        } else {
            $data['est_publie'] = false;
            $data['date_publication'] = null;
        }

        // Gérer la notification
        if ($request->notifier_enseignant) {
            $data['notifier_enseignant'] = true;
            $data['date_notification'] = now();
        }

        // Mise à jour des vérifications horaires pour 9h-12h et 14h-17h
        $periodeMatinDebut = '09:00';
        $periodeMatinFin = '12:00';
        $periodeApresMidiDebut = '14:00';
        $periodeApresMidiFin = '17:00';

        $heureDebut = $request->heure_debut;
        $heureFin = $request->heure_fin;

        // Déterminer la période
        $periode = (substr($heureDebut, 0, 2) < '12') ? 'matin' : 'apres_midi';

        // Vérifier les limites horaires
        if ($periode === 'matin' && (strtotime($heureDebut) < strtotime($periodeMatinDebut) || strtotime($heureFin) > strtotime($periodeMatinFin))) {
            return back()->withErrors(['heure_debut' => 'Les horaires du matin doivent être entre 9h et 12h'])->withInput();
        }
        if ($periode === 'apres_midi' && (strtotime($heureDebut) < strtotime($periodeApresMidiDebut) || strtotime($heureFin) > strtotime($periodeApresMidiFin))) {
            return back()->withErrors(['heure_debut' => 'Les horaires de l\'après-midi doivent être entre 14h et 17h'])->withInput();
        }

        // Créer l'emploi du temps avec les données nécessaires
        $emploi = EmploiDuTemps::create([
            'classe_id' => $request->input('classe_id'),
            'module_id' => $request->input('module_id'),
            'enseignant_id' => $request->input('enseignant_id'),
            'jour_semaine' => $request->input('jour_semaine'),
            'heure_debut' => $request->input('heure_debut'),
            'heure_fin' => $request->input('heure_fin'),
            'type' => $request->input('type'),
            'salle' => $request->input('salle'),
            'date_debut_semaine' => $dateDebut,
            'date_fin_semaine' => $dateFin,
            'semaine_annee' => $semaineAnnee,
            'est_actif' => true,
            'statut' => $request->input('statut'),
            'est_publie' => $request->input('statut') === 'publie',
            'date_publication' => $request->input('statut') === 'publie' ? now() : null,
        ]);

        // Recharger l'instance avec les relations
        $emploi->refresh();
        $emploi->load(['module', 'enseignant']);

        // Stocker les informations en session avec accès sécurisé aux attributs
        session()->flash('new_emploi_id', $emploi->getKey());
        session()->flash('new_emploi_details', [
            'id' => $emploi->getKey(),
            'jour' => $emploi->getRawOriginal('jour_semaine') ?? 'lundi',
            'periode' => (int)substr($emploi->getRawOriginal('heure_debut') ?? '09:00', 0, 2) < 12 ? 'matin' : 'apres_midi',
            'heure_debut' => $emploi->getRawOriginal('heure_debut') ?? '09:00',
            'heure_fin' => $emploi->getRawOriginal('heure_fin') ?? '12:00',
            'module' => optional($emploi->module)->nom ?? 'N/A',
            'enseignant' => optional($emploi->enseignant)->nom . ' ' . optional($emploi->enseignant)->prenom,
        ]);

        // Générer automatiquement les séances si l'emploi est publié
        if ($emploi->est_publie) {
            $seanceService = new SeanceGenerationService();
            $seances = $seanceService->genererSeancesPourEmploi($emploi, $request->date_debut_semaine);

            if ($seances->isNotEmpty()) {
                session()->flash('seances_generes', $seances->count());
            }
        }

        // Forcer la publication si ce n'est pas déjà fait
        if (!$emploi->est_publie) {
            $emploi->update([
                'est_publie' => true,
                'date_publication' => now(),
                'statut' => 'publie'
            ]);
        }

        return redirect()->route('admin.emplois.index', ['semaine' => $request->date_debut_semaine])
            ->with('success', 'Cours créé et publié avec succès !' . ($emploi->est_publie ? ' Les séances ont été générées automatiquement.' : ''))
            ->with('refresh', true);
    }

    /**
     * Enregistre un emploi du temps complet pour une semaine
     */
    public function storeSemaine(Request $request)
    {
        // Vérifier les permissions pour les coordinateurs
        if (auth()->user()->role === 'coordinateur') {
            $coordinateurClasseIds = request()->attributes->get('coordinateur_classe_ids', []);
            if (!in_array($request->classe_id, $coordinateurClasseIds)) {
                abort(403, 'Vous ne pouvez pas créer un emploi du temps pour une classe que vous ne gérez pas.');
            }
        }

        $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'date_debut_semaine' => 'required|date',
            'date_fin_semaine' => 'required|date|after_or_equal:date_debut_semaine',
            'statut' => 'required|in:brouillon,planifie,publie',
            'planification' => 'array',
            'jours_feries' => 'array',
            'jours_malentendu' => 'array',
            'commentaires_generaux' => 'nullable|string|max:1000',
            'notifier_enseignants' => 'boolean',
        ]);

        $classe = Classe::findOrFail($request->classe_id);

        // Correction : utiliser la semaine affichée si transmise via l'URL
        $semaineAffichee = $request->input('semaine_affichee');
        if ($semaineAffichee) {
            $dateDebut = Carbon::parse($semaineAffichee)->startOfWeek()->format('Y-m-d');
            $dateFin = Carbon::parse($semaineAffichee)->endOfWeek()->format('Y-m-d');
        } else {
            // Fallback sur les dates saisies
            $dateDebut = Carbon::parse($request->date_debut_semaine)->startOfWeek()->format('Y-m-d');
            $dateFin = Carbon::parse($request->date_debut_semaine)->endOfWeek()->format('Y-m-d');
        }
        $semaineAnnee = Carbon::parse($dateDebut)->weekOfYear;
        $joursFeries = $request->jours_feries ?? [];
        $joursMalentendu = $request->jours_malentendu ?? [];
        $planification = $request->planification ?? [];
        $emploisCrees = [];

        try {
            \DB::beginTransaction();

            // Traiter chaque jour de la semaine
            $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];

            foreach ($joursSemaine as $jour) {
                // Vérifier si c'est un jour férié
                if (in_array($jour, $joursFeries)) {
                    continue; // Pas de cours ce jour
                }

                // Traiter les périodes (matin et après-midi)
                $periodes = [
                    'matin' => ['label' => 'Matin', 'heure_debut' => '09:00', 'heure_fin' => '12:00'],
                    'apres_midi' => ['label' => 'Après-midi', 'heure_debut' => '14:00', 'heure_fin' => '17:00'],
                ];

                foreach ($periodes as $periodeKey => $periode) {
                    if (isset($planification[$jour][$periodeKey])) {
                        $cours = $planification[$jour][$periodeKey];

                        // Vérifier si un module est sélectionné
                        if (!empty($cours['module_id'])) {
                            // Validation des champs requis
                            if (empty($cours['enseignant_id']) || empty($cours['type']) ||
                                empty($cours['salle']) || empty($cours['heure_debut']) || empty($cours['heure_fin'])) {
                                throw new \Exception("Tous les champs sont requis pour le cours du {$jour} ({$periode['label']})");
                            }

                            // Vérifier que l'heure de fin est après l'heure de début
                            if ($cours['heure_debut'] >= $cours['heure_fin']) {
                                throw new \Exception("L'heure de fin doit être après l'heure de début pour le cours du {$jour} ({$periode['label']})");
                            }

                            // Vérifier les limites horaires
                            if ($periodeKey === 'matin' && (strtotime($cours['heure_debut']) < strtotime('09:00') || strtotime($cours['heure_fin']) > strtotime('12:00'))) {
                                throw new \Exception("Les horaires du matin doivent être entre 9h et 12h pour le cours du {$jour}");
                            }
                            if ($periodeKey === 'apres_midi' && (strtotime($cours['heure_debut']) < strtotime('14:00') || strtotime($cours['heure_fin']) > strtotime('17:00'))) {
                                throw new \Exception("Les horaires de l'après-midi doivent être entre 14h et 17h pour le cours du {$jour}");
                            }

                            // Préparer les données
                            $data = [
                                'classe_id' => $request->classe_id,
                                'module_id' => $cours['module_id'],
                                'enseignant_id' => $cours['enseignant_id'],
                                'jour_semaine' => $jour,
                                'heure_debut' => $cours['heure_debut'],
                                'heure_fin' => $cours['heure_fin'],
                                'type' => $cours['type'],
                                'salle' => $cours['salle'],
                                'date_debut_semaine' => $dateDebut,
                                'date_fin_semaine' => $dateFin,
                                'semaine_annee' => $semaineAnnee,
                                'est_actif' => true,
                                'statut' => 'publie',
                                'est_publie' => true,
                                'date_publication' => now(),
                                'commentaires' => $cours['commentaires'] ?? null,
                                'notes_enseignant' => in_array($jour, $joursMalentendu) ? 'Malentendu - Cours suspendu' : null,
                            ];

                            // Créer l'emploi du temps
                            $emploiDuTemps = EmploiDuTemps::create($data);
                            $emploisCrees[] = $emploiDuTemps;
                        }
                    }
                }
            }

            // Ajouter les commentaires généraux à tous les emplois créés
            if (!empty($request->commentaires_generaux)) {
                foreach ($emploisCrees as $emploi) {
                    $commentaires = $emploi->commentaires;
                    $commentaires .= "\n\nCommentaires généraux de la semaine :\n" . $request->commentaires_generaux;
                    $emploi->update(['commentaires' => $commentaires]);
                }
            }

            // Notifier les enseignants si demandé
            if ($request->notifier_enseignants) {
                $this->notifierEnseignantsSemaine($emploisCrees);
            }

            \DB::commit();

            // Générer automatiquement les séances pour les emplois publiés
            $seancesGeneres = 0;
            if ($request->statut === 'publie') {
                $seanceService = new SeanceGenerationService();
                foreach ($emploisCrees as $emploi) {
                    $seances = $seanceService->genererSeancesPourEmploi($emploi, $dateDebut);
                    $seancesGeneres += $seances->count();
                }
            }

            $message = count($emploisCrees) . ' cours créés avec succès pour la semaine du ' .
                Carbon::parse($dateDebut)->format('d/m/Y') . ' au ' . Carbon::parse($dateFin)->format('d/m/Y');

            if (!empty($joursFeries)) {
                $message .= ' (Jours fériés : ' . implode(', ', array_map('ucfirst', $joursFeries)) . ')';
            }

            if (!empty($joursMalentendu)) {
                $message .= ' (Malentendus : ' . implode(', ', array_map('ucfirst', $joursMalentendu)) . ')';
            }

            if ($seancesGeneres > 0) {
                $message .= " ({$seancesGeneres} séances générées automatiquement)";
            }

            // Après la transaction, on flash l'id du premier emploi créé (si au moins un)
            if (!empty($emploisCrees)) {
                session()->flash('new_emploi_id', $emploisCrees[0]->id);
            }

            // Redirection vers la semaine où les cours ont été ajoutés
            $redirectUrl = route('emplois.index');
            if ($semaineAffichee) {
                $redirectUrl .= '?semaine=' . $semaineAffichee;
            }

            return redirect($redirectUrl)->with('success', $message);

        } catch (\Exception $e) {
            \DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Notifier tous les enseignants d'une semaine
     */
    private function notifierEnseignantsSemaine($emploisDuTemps)
    {
        $enseignantsNotifies = [];

        foreach ($emploisDuTemps as $emploi) {
            $enseignantId = $emploi->enseignant_id;

            if (!in_array($enseignantId, $enseignantsNotifies)) {
                try {
                    $enseignant = $emploi->enseignant;
                    $classe = $emploi->classe;

                    \Log::info("Notification envoyée à l'enseignant {$enseignant->email} pour la semaine en {$classe->nom}");

                    $enseignantsNotifies[] = $enseignantId;

                } catch (\Exception $e) {
                    \Log::error("Erreur lors de l'envoi de notification: " . $e->getMessage());
                }
            }
        }
    }

    /**
     * Notifier l'enseignant par email
     */
    private function notifierEnseignant(EmploiDuTemps $emploiDuTemps)
    {
        try {
            $enseignant = $emploiDuTemps->enseignant;
            $classe = $emploiDuTemps->classe;
            $module = $emploiDuTemps->module;

            \Log::info("Notification envoyée à l'enseignant {$enseignant->email} pour le cours {$module->nom} en {$classe->nom}");

        } catch (\Exception $e) {
            \Log::error("Erreur lors de l'envoi de notification: " . $e->getMessage());
        }
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(EmploiDuTemps $emploi)
    {
        // Vérifier les permissions pour les coordinateurs
        if (auth()->user()->role === 'coordinateur') {
            $coordinateurClasseIds = request()->attributes->get('coordinateur_classe_ids', []);
            if (!in_array($emploi->classe_id, $coordinateurClasseIds)) {
                abort(403, 'Vous n\'avez pas le droit de modifier cet emploi du temps.');
            }
        }

        // Filtrer les classes selon le rôle
        if (auth()->user()->role === 'coordinateur') {
            $coordinateurClasseIds = request()->attributes->get('coordinateur_classe_ids', []);
            $classes = Classe::whereIn('id', $coordinateurClasseIds)->get();
        } else {
            $classes = Classe::all();
        }

        $modules = Module::all();
        $enseignants = User::where('role', 'enseignant')->get();
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];

        // Utiliser une vue différente selon le rôle
        if (auth()->user()->role === 'coordinateur') {
            return view('coordinateur.emplois.edit', compact('emploi', 'classes', 'modules', 'enseignants', 'joursSemaine'));
        } else {
            return view('admin.emplois.edit', compact('emploi', 'classes', 'modules', 'enseignants', 'joursSemaine'));
        }
    }

    /**
     * Met à jour un emploi du temps
     */
    public function update(Request $request, EmploiDuTemps $emploi)
    {
        // Vérifier les permissions pour les coordinateurs
        if (auth()->user()->role === 'coordinateur') {
            $coordinateurClasseIds = request()->attributes->get('coordinateur_classe_ids', []);
            if (!in_array($emploi->classe_id, $coordinateurClasseIds)) {
                abort(403, 'Vous n\'avez pas le droit de modifier cet emploi du temps.');
            }

            // Vérifier que la nouvelle classe appartient aussi au coordinateur
            if (!in_array($request->classe_id, $coordinateurClasseIds)) {
                abort(403, 'Vous ne pouvez pas assigner cet emploi du temps à une classe que vous ne gérez pas.');
            }
        }

        $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'module_id' => 'required|exists:modules,id',
            'enseignant_id' => 'required|exists:users,id',
            'jour_semaine' => 'required|in:lundi,mardi,mercredi,jeudi,vendredi',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'type' => 'required|in:presentiel,elearning,workshop',
            'salle' => 'required|string|max:255',
        ]);

        $emploi->update($request->all());

        // Redirection selon le rôle
        if (auth()->user()->role === 'coordinateur') {
            return redirect()->route('coordinateur.emplois')->with('success', 'Emploi du temps mis à jour avec succès !');
        } else {
            return redirect()->route('admin.emplois.index')->with('success', 'Emploi du temps mis à jour avec succès !');
        }
    }

    /**
     * Supprime un emploi du temps
     */
    public function destroy(EmploiDuTemps $emploi)
    {
        // Vérifier les permissions pour les coordinateurs
        if (auth()->user()->role === 'coordinateur') {
            $coordinateurClasseIds = request()->attributes->get('coordinateur_classe_ids', []);
            if (!in_array($emploi->classe_id, $coordinateurClasseIds)) {
                abort(403, 'Vous n\'avez pas le droit de supprimer cet emploi du temps.');
            }
        }

        $emploi->delete();

        // Redirection selon le rôle
        if (auth()->user()->role === 'coordinateur') {
            return redirect()->route('coordinateur.emplois')->with('success', 'Emploi du temps supprimé avec succès !');
        } else {
            return redirect()->route('emplois.index')->with('success', 'Emploi du temps supprimé avec succès !');
        }
    }

    /**
     * Génère les séances pour la semaine suivante (vendredi au dimanche)
     */
    public function genererSeancesSemaine(Request $request)
    {
        $dateSemaine = $request->input('date_semaine') ? Carbon::parse($request->input('date_semaine')) : Carbon::now();

        try {
            \Illuminate\Support\Facades\Artisan::call('seances:generer', ['--semaine' => $dateSemaine->format('Y-m-d')]);

            return redirect()->back()->with('success', 'Séances générées avec succès pour la semaine du ' . $dateSemaine->startOfWeek()->format('d/m/Y') . ' au ' . $dateSemaine->endOfWeek()->format('d/m/Y'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la génération des séances : ' . $e->getMessage());
        }
    }

    /**
     * Affiche l'emploi du temps public pour les étudiants
     */
    public function emploiDuTempsPublic($classeId = null)
    {
        $user = auth()->user();
        $classes = Classe::all();
        $classeSelectionnee = $classeId ? Classe::find($classeId) : $classes->first();

        // Filtrer les classes selon le rôle de l'utilisateur
        if ($user) {
            if ($user->isEtudiant()) {
                // Étudiant : voir seulement sa classe
                $classes = collect([$user->classe])->filter();
                if (!$classeSelectionnee || ($classeSelectionnee && $user->classe && $classeSelectionnee->id !== $user->classe->id)) {
                    $classeSelectionnee = $user->classe;
                }
            } elseif ($user->isParent()) {
                // Parent : voir les classes de ses enfants
                $classesEnfants = $user->enfants()->with('classe')->get()->pluck('classe')->unique('id');
                $classes = $classesEnfants;
                if (!$classeSelectionnee || ($classeSelectionnee && !$classes->contains('id', $classeSelectionnee->id))) {
                    $classeSelectionnee = $classes->first();
                }
            } elseif ($user->isEnseignant()) {
                // Enseignant : voir seulement les classes où il enseigne
                $classesEnseignant = EmploiDuTemps::where('enseignant_id', $user->id)
                    ->where('est_publie', true)
                    ->with('classe')
                    ->get()
                    ->pluck('classe')
                    ->unique('id');
                $classes = $classesEnseignant;
                if (!$classeSelectionnee || ($classeSelectionnee && !$classes->contains('id', $classeSelectionnee->id))) {
                    $classeSelectionnee = $classes->first();
                }
            }
            // Admin et Coordinateur : voir toutes les classes
        }

        if ($classeSelectionnee && $classeSelectionnee->id) {
            // Calculer la semaine actuelle (lundi au vendredi)
            $semaineActuelle = now()->startOfWeek();
            $semaineFin = $semaineActuelle->copy()->addDays(4);

            // Récupérer l'emploi du temps actuel (semaine courante)
            $query = EmploiDuTemps::with(['module', 'enseignant'])
                ->where('classe_id', $classeSelectionnee->id)
                ->where('est_actif', true)
                ->where('est_publie', true)
                ->where('date_debut_semaine', $semaineActuelle->format('Y-m-d'));

            // Pour les enseignants, filtrer seulement leurs cours
            if ($user && $user->isEnseignant()) {
                $query->where('enseignant_id', $user->id);
            }

            $emploisDuTemps = $query
                ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
                ->orderBy('heure_debut')
                ->get()
                ->groupBy('jour_semaine');

            // Récupérer l'historique des emplois du temps (toutes les semaines publiées)
            $historiqueEmplois = EmploiDuTemps::with(['module', 'enseignant'])
                ->where('classe_id', $classeSelectionnee->id)
                ->where('est_publie', true)
                ->orderByDesc('date_debut_semaine')
                ->get()
                ->groupBy('date_debut_semaine');

            // Organiser l'historique par semaine
            $historiqueParSemaine = [];
            foreach ($historiqueEmplois as $dateSemaine => $emplois) {
                // Calculer la date de fin (vendredi) à partir de la date de début (lundi)
                $lundi = Carbon::parse($dateSemaine);
                $vendredi = $lundi->copy()->addDays(4); // Lundi + 4 jours = Vendredi

                $semaine = [
                    'date_debut' => $dateSemaine,
                    'date_fin' => $vendredi->format('Y-m-d'),
                    'emplois' => $emplois->groupBy('jour_semaine'),
                    'nombre_cours' => $emplois->count(),
                    'est_actuelle' => $emplois->first()->est_actif
                ];
                $historiqueParSemaine[] = $semaine;
            }
        } else {
            $emploisDuTemps = collect();
            $historiqueParSemaine = [];
        }

        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];

        // Déterminer les permissions de modification
        $peutModifier = $user && ($user->isAdmin() || $user->isCoordinateur());

        return view('emplois.public', compact('emploisDuTemps', 'classes', 'classeSelectionnee', 'joursSemaine', 'peutModifier', 'historiqueParSemaine'));
    }

    /**
     * Affiche l'emploi du temps de l'enseignant connecté (regroupé par classe)
     */
    public function emploiDuTempsEnseignant(Request $request)
{
    $enseignant = auth()->user();

    // Déterminer la semaine à afficher
    $semaineParam = $request->get('semaine');
    $lundi = $semaineParam ? Carbon::parse($semaineParam)->startOfWeek(Carbon::MONDAY) : now()->startOfWeek(Carbon::MONDAY);
    $dimanche = $lundi->copy()->endOfWeek(Carbon::SUNDAY);
    $semaineNumero = $lundi->weekOfYear;

    // Calculer lundi de la semaine précédente et suivante
    $lundiPrecedent = $lundi->copy()->subWeek()->format('Y-m-d');
    $lundiSuivant = $lundi->copy()->addWeek()->format('Y-m-d');

    // Emplois du temps de la semaine sélectionnée
    $emploisDuTemps = EmploiDuTemps::with(['module', 'classe', 'enseignant'])
        ->where('enseignant_id', $enseignant->id)
        ->where('est_actif', true)
        ->where('est_publie', true)
        ->where('est_jour_ferie', false)
        ->where('est_malentendu', false)
        ->where('date_debut_semaine', $lundi->format('Y-m-d'))
        ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
        ->orderBy('heure_debut')
        ->get()
        ->map(function ($emploi) use ($lundi) {
            $emploi->heure_debut = Carbon::parse($emploi->heure_debut)->format('H:i');
            $emploi->heure_fin = Carbon::parse($emploi->heure_fin)->format('H:i');
            $emploi->peut_saisir = $emploi->isAujourdhui();
            // Charger la séance correspondante
            $emploi->seance = Seance::where('module_id', $emploi->module_id)
                ->where('enseignant_id', $emploi->enseignant_id)
                ->where('classe_id', $emploi->classe_id)
                ->where('date_debut', '>=', $lundi->copy()->startOfDay())
                ->where('date_debut', '<=', $lundi->copy()->addDays(4)->endOfDay())
                ->whereRaw("DATE_FORMAT(date_debut, '%H:%i') = ?", [$emploi->heure_debut])
                ->whereRaw("DATE_FORMAT(date_fin, '%H:%i') = ?", [$emploi->heure_fin])
                ->where('type', $emploi->type)
                ->first();
            return $emploi;
        })
        ->groupBy('classe_id');

    // Historique des emplois du temps précédents
    $historiqueEmplois = EmploiDuTemps::with(['module', 'classe', 'enseignant'])
        ->where('enseignant_id', $enseignant->id)
        ->where('est_actif', true)
        ->where('est_publie', true)
        ->where('est_jour_ferie', false)
        ->where('est_malentendu', false)
        ->where('date_debut_semaine', '<', $lundi)
        ->orderByDesc('date_debut_semaine')
        ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
        ->orderBy('heure_debut')
        ->get()
        ->map(function ($emploi) {
            $emploi->heure_debut = Carbon::parse($emploi->heure_debut)->format('H:i');
            $emploi->heure_fin = Carbon::parse($emploi->heure_fin)->format('H:i');
            return $emploi;
        });

    // Semaines disponibles pour la navigation
    $semainesDisponibles = EmploiDuTemps::where('enseignant_id', $enseignant->id)
        ->where('est_actif', true)
        ->where('est_publie', true)
        ->where('est_jour_ferie', false)
        ->where('est_malentendu', false)
        ->select('date_debut_semaine', 'date_fin_semaine', 'semaine_annee')
        ->distinct()
        ->orderByDesc('date_debut_semaine')
        ->get()
        ->map(function ($emploi) {
            $lundi = Carbon::parse($emploi->date_debut_semaine)->startOfWeek(Carbon::MONDAY);
            return [
                'lundi' => $lundi->format('Y-m-d'),
                'vendredi' => $lundi->copy()->addDays(4)->format('Y-m-d'),
                'semaine' => $emploi->semaine_annee,
                'periode' => $lundi->format('d/m/Y') . ' au ' . $lundi->copy()->addDays(4)->format('d/m/Y'),
            ];
        })
        ->unique('semaine')
        ->values();

    // Organiser par classe et jour
    $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
    $periodes = [
        'matin' => ['label' => 'Matin', 'heure_debut' => '09:00', 'heure_fin' => '12:00'],
        'apres_midi' => ['label' => 'Après-midi', 'heure_debut' => '14:00', 'heure_fin' => '17:00'],
    ];
    $emploiParClasse = [];
    $actions = $enseignant->hasRole(['admin', 'coordinateur']);

    foreach ($emploisDuTemps as $classeId => $emplois) {
        $classe = $emplois->first()->classe;
        $emploisGroupes = collect();
        foreach ($joursSemaine as $jour) {
            $emploisGroupes[$jour] = $emplois->filter(function ($emploi) use ($jour) {
                return $emploi->jour_semaine === $jour;
            });
        }
        $emploiParClasse[$classeId] = [
            'classe' => $classe,
            'emplois' => $emploisGroupes,
        ];
    }

    return view('enseignant.emploi-du-temps', compact(
        'emploiParClasse',
        'joursSemaine',
        'periodes',
        'enseignant',
        'historiqueEmplois',
        'semainesDisponibles',
        'lundi',
        'dimanche',
        'lundiPrecedent',
        'lundiSuivant',
        'semaineNumero',
        'actions'
    ));
}

    /**
     * Affiche l'emploi du temps d'un enseignant spécifique (pour admin/coordinateur)
     */
    public function emploiDuTempsEnseignantSpecifique($enseignantId = null)
    {
        // Vérifier les permissions
        if (!auth()->user()->hasRole(['admin', 'coordinateur'])) {
            abort(403, 'Accès non autorisé');
        }

        $enseignants = User::where('role', 'enseignant')->get();
        $enseignantSelectionne = $enseignantId ? User::find($enseignantId) : $enseignants->first();

        if ($enseignantSelectionne) {
            // Récupérer l'emploi du temps de l'enseignant sélectionné regroupé par classe
            $emploisDuTemps = EmploiDuTemps::with(['module', 'classe'])
                ->where('enseignant_id', $enseignantSelectionne->id)
                ->where('est_actif', true)
                ->orderBy('classe_id')
                ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
                ->orderBy('heure_debut')
                ->get()
                ->groupBy('classe_id');

            // Organiser par classe puis par jour
            $emploiParClasse = [];
            $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];

            foreach ($emploisDuTemps as $classeId => $emplois) {
                $classe = $emplois->first()->classe;
                $emploiParClasse[$classeId] = [
                    'classe' => $classe,
                    'emplois' => $emplois->groupBy('jour_semaine')
                ];
            }
        } else {
            $emploiParClasse = [];
        }

        return view('admin.emploi-du-temps-enseignant', compact('emploiParClasse', 'joursSemaine', 'enseignants', 'enseignantSelectionne'));
    }

    /**
     * Affiche le planning de la semaine courante
     */
    public function planningSemaine(Request $request)
    {
        $enseignant = auth()->user();

        // Déterminer la semaine à afficher
        $semaineParam = $request->get('semaine');
        $lundi = $semaineParam ? Carbon::parse($semaineParam)->startOfWeek(Carbon::MONDAY) : now()->startOfWeek(Carbon::MONDAY);
        $vendredi = $lundi->copy()->addDays(4);

        // Récupérer les séances organisées par jour
        $planningOrganise = EmploiDuTemps::getSeancesParJourEtCreneau($enseignant->id, $lundi);

        // Calculer les statistiques
        $statistiques = EmploiDuTemps::calculerStatistiques($planningOrganise);

        // Récupérer les semaines disponibles
        $semainesDisponibles = EmploiDuTemps::getSemainesDisponibles($enseignant->id);

        // Définir les jours de la semaine
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];

        // Vérifier les permissions pour les actions
        $actions = $enseignant->hasRole(['admin', 'coordinateur']);

        // Ajouter un log pour déboguer
        Log::info('Variables passées à la vue', [
            'joursSemaine' => $joursSemaine,
            'lundi' => $lundi->toDateString(),
            'vendredi' => $vendredi->toDateString(),
            'planningOrganise' => $planningOrganise->toArray(),
            'semainesDisponibles' => $semainesDisponibles->toArray(),
            'statistiques' => $statistiques,
            'actions' => $actions,
        ]);

        return view('enseignant.planning-semaine', compact(
            'planningOrganise',
            'joursSemaine',
            'enseignant',
            'semainesDisponibles',
            'lundi',
            'vendredi',
            'statistiques',
            'actions'
        ));
    }


    /**
     * Génère les séances pour la semaine courante
     */
    public function genererSeances(Request $request)
    {
        try {
            $dateSemaine = $request->input('date_semaine') ? Carbon::parse($request->input('date_semaine')) : now();
            $force = $request->input('force', false);

            $params = ['--semaine' => $dateSemaine->format('Y-m-d')];
            if ($force) {
                $params['--force'] = true;
            }

            \Artisan::call('seances:generer', $params);
            $output = \Artisan::output();

            return redirect()->back()->with('success', 'Séances générées avec succès !');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la génération des séances : ' . $e->getMessage());
        }
    }

    /**
     * Annuler une séance
     */
    public function annulerSeance($id)
    {
        $seance = Seance::findOrFail($id);
        $seance->etat = 'annulee';
        $seance->save();
        return redirect()->back()->with('success', 'Séance annulée avec succès.');
    }

    /**
     * Reporter une séance
     */
    public function reporterSeance(Request $request, $id)
    {
        $seance = Seance::findOrFail($id);
        $request->validate([
            'nouvelle_date_debut' => 'required|date',
            'nouvelle_date_fin' => 'required|date|after:nouvelle_date_debut',
        ]);
        $seance->etat = 'reportee';
        $seance->date_debut = $request->nouvelle_date_debut;
        $seance->date_fin = $request->nouvelle_date_fin;
        $seance->save();
        return redirect()->back()->with('success', 'Séance reportée avec succès.');
    }

    /**
     * Publier un emploi du temps aux enseignants
     */
    public function publierEmploiDuTemps(EmploiDuTemps $emploi)
    {
        try {
            $emploi->update([
                'est_publie' => true,
                'date_publication' => now(),
                'statut' => 'publie'
            ]);

            // Notifier l'enseignant
            $this->notifierEnseignant($emploi);

            return redirect()->back()->with('success', 'Emploi du temps publié avec succès ! L\'enseignant a été notifié.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la publication : ' . $e->getMessage());
        }
    }

    /**
     * Publier tous les emplois du temps d'une semaine
     */
    public function publierSemaine(Request $request)
    {
        $request->validate([
            'date_debut_semaine' => 'required|date',
            'classe_id' => 'nullable|exists:classes,id'
        ]);

        try {
            $query = EmploiDuTemps::where('date_debut_semaine', $request->date_debut_semaine)
                                 ->where('statut', '!=', 'publie');

            if ($request->classe_id) {
                $query->where('classe_id', $request->classe_id);
            }

            $emplois = $query->get();
            $count = 0;

            foreach ($emplois as $emploi) {
                $emploi->update([
                    'est_publie' => true,
                    'date_publication' => now(),
                    'statut' => 'publie'
                ]);

                $this->notifierEnseignant($emploi);
                $count++;
            }

            return redirect()->back()->with('success', "{$count} emploi(s) du temps publié(s) avec succès !");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la publication : ' . $e->getMessage());
        }
    }

    /**
     * Génère les séances à partir des emplois du temps publiés
     */
    public function genererSeancesFromEmploiDuTemps(Request $request)
    {
        $request->validate([
            'semaine' => 'required|date',
            'force' => 'boolean'
        ]);

        try {
            $semaine = Carbon::parse($request->semaine);
            $force = $request->boolean('force');

            $command = 'seances:generer-from-emploi';
            $params = ['--semaine' => $semaine->format('Y-m-d')];

            if ($force) {
                $params['--force'] = true;
            }

            \Artisan::call($command, $params);
            $output = \Artisan::output();

            return redirect()->back()->with('success', 'Séances générées avec succès depuis les emplois du temps publiés !');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la génération des séances : ' . $e->getMessage());
        }
    }
}
