<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmploiDuTemps;
use App\Models\Module;
use App\Models\Classe;
use App\Models\Seance;
use App\Models\User;
use Carbon\Carbon;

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

        // Ajout : récupération de toutes les semaines publiées (distinctes)
        $semainesPubliees = EmploiDuTemps::where('est_publie', true)
            ->orderByDesc('date_debut_semaine')
            ->get(['date_debut_semaine', 'date_fin_semaine'])
            ->unique('date_debut_semaine')
            ->values();

        // Ajout : gestion du paramètre GET 'semaine' (date_debut_semaine)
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
                  ->orWhere('code', 'like', "%$search%") ;
            });
        }
        // Ajout : filtrer par la semaine sélectionnée
        if ($semaineDebut && $semaineFin) {
            $query->whereDate('date_debut_semaine', $semaineDebut)
                  ->whereDate('date_fin_semaine', $semaineFin);
        }
        $emplois = $query->orderBy($sort, $direction)->paginate(10)->appends($request->all());
        $classes = Classe::all();
        $modules = Module::all();
        $enseignants = User::where('role', 'enseignant')->get();

        // Définir $joursSemaine au début de la méthode
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];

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
                foreach ($joursSemaine as $jour) {
                    $emploisGroupes[$jour] = $emploisClasse->filter(function($emploi) use ($jour) {
                        return $emploi->jour_semaine === $jour;
                    });
                }

                $emploisParClasse[$classe->id] = [
                    'classe' => $classe,
                    'emplois' => $emploisGroupes,
                    'emploi_id' => optional($emploisClasse->first())->id,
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

        return view('admin.emplois.index', compact('emplois', 'classes', 'modules', 'enseignants',
            'search', 'classeId', 'jour', 'type', 'sort', 'direction', 'semaineDebut', 'semaineFin',
            'emploisParClasse', 'historiquesParClasse', 'semainesPubliees', 'joursSemaine'));
    }

    /**
     * Affiche le formulaire de création d'emploi du temps
     */
    public function create(Request $request)
    {
        $classes = Classe::all();
        $modules = Module::all();
        $enseignants = User::where('role', 'enseignant')->get();
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];

        // Ajout : récupération des paramètres pour pré-remplir le formulaire
        $date_debut_semaine = $request->input('date_debut_semaine') ?? Carbon::now()->startOfWeek()->format('Y-m-d');
        $date_fin_semaine = $request->input('date_fin_semaine') ?? Carbon::now()->endOfWeek()->format('Y-m-d');
        $classe_id = $request->input('classe_id');

        return view('admin.emplois.create', compact('classes', 'modules', 'enseignants', 'joursSemaine', 'date_debut_semaine', 'date_fin_semaine', 'classe_id'));
    }

    /**
     * Enregistre un nouvel emploi du temps
     */
    public function store(Request $request)
    {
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
        $conflit = \App\Models\EmploiDuTemps::where('enseignant_id', $request->enseignant_id)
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

        // Amélioration de la vérification des horaires
        $periodeMatinDebut = '08:00';
        $periodeMatinFin = '12:00';
        $periodeApresMidiDebut = '14:00';
        $periodeApresMidiFin = '18:00';

        $heureDebut = $request->heure_debut;
        $heureFin = $request->heure_fin;

        // Déterminer la période
        $periode = (substr($heureDebut, 0, 2) < '12') ? 'matin' : 'apres_midi';

        // Vérifier les limites horaires
        if ($periode === 'matin' && (strtotime($heureDebut) < strtotime($periodeMatinDebut) || strtotime($heureFin) > strtotime($periodeMatinFin))) {
            return back()->withErrors(['heure_debut' => 'Les horaires du matin doivent être entre 8h et 12h'])->withInput();
        }
        if ($periode === 'apres_midi' && (strtotime($heureDebut) < strtotime($periodeApresMidiDebut) || strtotime($heureFin) > strtotime($periodeApresMidiFin))) {
            return back()->withErrors(['heure_debut' => 'Les horaires de l\'après-midi doivent être entre 14h et 18h'])->withInput();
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

        return redirect()->route('admin.emplois.index', ['semaine' => $request->date_debut_semaine])
            ->with('success', 'Cours créé avec succès !');
    }

    /**
     * Enregistre un emploi du temps complet pour une semaine
     */
    public function storeSemaine(Request $request)
    {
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
                $periodes = ['matin', 'apres_midi'];

                foreach ($periodes as $periode) {
                    if (isset($planification[$jour][$periode])) {
                        $cours = $planification[$jour][$periode];

                        // Vérifier si un module est sélectionné
                        if (!empty($cours['module_id'])) {
                            // Validation des champs requis
                            if (empty($cours['enseignant_id']) || empty($cours['type']) ||
                                empty($cours['salle']) || empty($cours['heure_debut']) || empty($cours['heure_fin'])) {
                                throw new \Exception("Tous les champs sont requis pour le cours du {$jour} ({$periode})");
                            }

                            // Vérifier que l'heure de fin est après l'heure de début
                            if ($cours['heure_debut'] >= $cours['heure_fin']) {
                                throw new \Exception("L'heure de fin doit être après l'heure de début pour le cours du {$jour} ({$periode})");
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

            $message = count($emploisCrees) . ' cours créés avec succès pour la semaine du ' .
                \Carbon\Carbon::parse($dateDebut)->format('d/m/Y') . ' au ' . \Carbon\Carbon::parse($dateFin)->format('d/m/Y');

            if (!empty($joursFeries)) {
                $message .= ' (Jours fériés : ' . implode(', ', array_map('ucfirst', $joursFeries)) . ')';
            }

            if (!empty($joursMalentendu)) {
                $message .= ' (Malentendus : ' . implode(', ', array_map('ucfirst', $joursMalentendu)) . ')';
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

                    // Ici vous pouvez implémenter l'envoi d'email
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

            // Ici vous pouvez implémenter l'envoi d'email
            // Pour l'instant, on va juste logger l'information
            \Log::info("Notification envoyée à l'enseignant {$enseignant->email} pour le cours {$module->nom} en {$classe->nom}");

            // Exemple d'email (à implémenter avec Laravel Mail)
            // Mail::to($enseignant->email)->send(new EmploiDuTempsNotification($emploiDuTemps));

        } catch (\Exception $e) {
            \Log::error("Erreur lors de l'envoi de notification: " . $e->getMessage());
        }
    }

    /**
     * Affiche le formulaire d'édition
     */
    public function edit(EmploiDuTemps $emploi)
    {
        $classes = Classe::all();
        $modules = Module::all();
        $enseignants = User::where('role', 'enseignant')->get();
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];

        return view('admin.emplois.edit', compact('emploi', 'classes', 'modules', 'enseignants', 'joursSemaine'));
    }

    /**
     * Met à jour un emploi du temps
     */
    public function update(Request $request, EmploiDuTemps $emploi)
    {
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

        // Redirection vers la page admin au lieu de la page générale
        return redirect()->route('admin.emplois.index')->with('success', 'Emploi du temps mis à jour avec succès !');
    }

    /**
     * Supprime un emploi du temps
     */
    public function destroy(EmploiDuTemps $emploi)
    {
        $emploi->delete();

        return redirect()->route('emplois.index')->with('success', 'Emploi du temps supprimé avec succès !');
    }

    /**
     * Génère les séances pour la semaine suivante (vendredi au dimanche)
     */
    public function genererSeancesSemaine(Request $request)
    {
        $dateSemaine = $request->input('date_semaine') ? Carbon::parse($request->input('date_semaine')) : Carbon::now();

        try {
            \Artisan::call('seances:generer', ['--semaine' => $dateSemaine->format('Y-m-d')]);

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
        $classes = Classe::all();
        $classeSelectionnee = $classeId ? Classe::find($classeId) : $classes->first();

        if ($classeSelectionnee) {
            $emploisDuTemps = EmploiDuTemps::with(['module', 'enseignant'])
                ->where('classe_id', $classeSelectionnee->id)
                ->where('est_actif', true)
                ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
                ->orderBy('heure_debut')
                ->get()
                ->groupBy('jour_semaine');
        } else {
            $emploisDuTemps = collect();
        }

        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];

        return view('emplois.public', compact('emploisDuTemps', 'classes', 'classeSelectionnee', 'joursSemaine'));
    }

    /**
     * Affiche l'emploi du temps de l'enseignant connecté (regroupé par classe)
     */
    public function emploiDuTempsEnseignant()
    {
        $enseignant = auth()->user();
        $lundi = now()->startOfWeek(Carbon::MONDAY);
        $dimanche = now()->endOfWeek(Carbon::SUNDAY);

        // Emplois du temps de la semaine courante
        $emploisDuTemps = EmploiDuTemps::with(['module', 'classe'])
            ->where('enseignant_id', $enseignant->id)
            ->where('est_actif', true)
            ->where('est_publie', true)
            ->where('date_debut_semaine', '<=', $dimanche)
            ->where('date_fin_semaine', '>=', $lundi)
            ->orderByDesc('date_debut_semaine')
            ->orderBy('classe_id')
            ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
            ->orderBy('heure_debut')
            ->get()
            ->groupBy('classe_id');

        // Historique des emplois du temps précédents (hors semaine courante)
        $historiqueEmplois = EmploiDuTemps::with(['module', 'classe'])
            ->where('enseignant_id', $enseignant->id)
            ->where('est_actif', true)
            ->where('est_publie', true)
            ->where('date_fin_semaine', '<', $lundi)
            ->orderByDesc('date_debut_semaine')
            ->get();

        // Organiser par classe puis par jour pour la semaine courante
        $emploiParClasse = [];
        $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];

        foreach ($emploisDuTemps as $classeId => $emplois) {
            $classe = $emplois->first()->classe;
            $emploiParClasse[$classeId] = [
                'classe' => $classe,
                'emplois' => $emplois->groupBy('jour_semaine')
            ];
        }

        return view('enseignant.emploi-du-temps', compact('emploiParClasse', 'joursSemaine', 'enseignant', 'historiqueEmplois'));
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
    public function planningSemaine()
    {
        $enseignant = auth()->user();

        // Récupérer toutes les semaines où l'enseignant a des séances publiées
        $semainesPubliees = \App\Models\Seance::where('enseignant_id', $enseignant->id)
            ->orderBy('date_debut')
            ->get()
            ->map(function($s) {
                $lundi = \Carbon\Carbon::parse($s->date_debut)->startOfWeek(1)->format('Y-m-d');
                $vendredi = \Carbon\Carbon::parse($s->date_debut)->endOfWeek(5)->format('Y-m-d');
                return ['lundi' => $lundi, 'vendredi' => $vendredi];
            })
            ->unique('lundi')
            ->values();

        // Semaine sélectionnée
        $semaineParam = request('semaine');
        if ($semaineParam) {
            $lundi = \Carbon\Carbon::parse($semaineParam)->startOfWeek(1);
            $vendredi = $lundi->copy()->endOfWeek(5);
        } else {
            $lundi = now()->startOfWeek(1);
            $vendredi = $lundi->copy()->endOfWeek(5);
        }

        // Récupérer les séances de la semaine sélectionnée
        $seances = \App\Models\Seance::with(['module', 'classe'])
            ->where('enseignant_id', $enseignant->id)
            ->whereBetween('date_debut', [$lundi, $vendredi])
            ->orderBy('date_debut')
            ->get()
            ->groupBy(function($seance) {
                return ($seance->date_debut instanceof \Carbon\Carbon ? $seance->date_debut : \Carbon\Carbon::parse($seance->date_debut))->format('l');
            });

        // Organiser par jour
        $joursSemaine = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $planningOrganise = [];
        foreach ($joursSemaine as $jour) {
            $planningOrganise[$jour] = $seances->get($jour, collect());
        }

        return view('enseignant.planning-semaine', compact('planningOrganise', 'joursSemaine', 'lundi', 'vendredi', 'semainesPubliees'));
    }

    /**
     * Génère les séances pour la semaine courante
     */
    public function genererSeances(Request $request)
    {
        try {
            $dateSemaine = $request->input('date_semaine') ? \Carbon\Carbon::parse($request->input('date_semaine')) : now();
            \Artisan::call('seances:generer', ['--semaine' => $dateSemaine->format('Y-m-d')]);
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
        $seance = \App\Models\Seance::findOrFail($id);
        $seance->etat = 'annulee';
        $seance->save();
        return redirect()->back()->with('success', 'Séance annulée avec succès.');
    }

    /**
     * Reporter une séance
     */
    public function reporterSeance(Request $request, $id)
    {
        $seance = \App\Models\Seance::findOrFail($id);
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

