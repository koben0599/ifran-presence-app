<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Classe;
use App\Models\Module;
use App\Models\EmploiDuTemps;
use App\Models\Presence;
use App\Models\Seance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Tableau de bord administrateur
     */
    public function dashboard()
    {
        try {
            // Statistiques générales avec gestion d'erreur
            $stats = [
                'total_users' => User::count(),
                'total_classes' => Classe::count(),
                'total_modules' => Module::count(),
                'total_emplois' => EmploiDuTemps::count(),
                'total_presences' => Presence::count(),
                'total_seances' => Seance::count(),
            ];

            // Statistiques par rôle avec gestion d'erreur
            $roleStats = User::select('role', DB::raw('count(*) as count'))
                ->groupBy('role')
                ->pluck('count', 'role')
                ->toArray();

            // Ajouter les statistiques par rôle au tableau stats avec valeurs par défaut
            $stats['admins'] = $roleStats['admin'] ?? 0;
            $stats['coordinateurs'] = $roleStats['coordinateur'] ?? 0;
            $stats['enseignants'] = $roleStats['enseignant'] ?? 0;
            $stats['etudiants'] = $roleStats['etudiant'] ?? 0;
            $stats['parents'] = $roleStats['parent'] ?? 0;

            // Derniers utilisateurs créés avec gestion d'erreur
            $recentUsers = User::latest()->take(5)->get();

            // Présences par jour (7 derniers jours) avec gestion d'erreur
            $presencesByDay = Presence::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
                ->where('created_at', '>=', Carbon::now()->subDays(7))
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            // Récupérer les alertes globales avec gestion d'erreur
            $alertes = [];
            try {
                $alerteService = app(\App\Services\AlerteService::class);
                $alertes = $alerteService->getAlertesGlobales();
            } catch (\Exception $e) {
                // En cas d'erreur avec le service d'alertes, on continue sans alertes
                \Log::warning('Erreur lors de la récupération des alertes: ' . $e->getMessage());
                $alertes = [];
            }

            // Planning hebdomadaire - nombre de séances par jour
            $lundi = Carbon::now()->startOfWeek(Carbon::MONDAY);
            $planningHebdomadaire = [];
            $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];

            foreach ($joursSemaine as $jour) {
                $planningHebdomadaire[$jour] = Seance::where('date_debut', '>=', $lundi->copy()->addDays(array_search($jour, $joursSemaine)))
                    ->where('date_debut', '<', $lundi->copy()->addDays(array_search($jour, $joursSemaine) + 1))
                    ->count();
            }

            return view('admin.dashboard', compact('stats', 'roleStats', 'recentUsers', 'presencesByDay', 'alertes', 'planningHebdomadaire', 'lundi'));

        } catch (\Exception $e) {
            \Log::error('Erreur dans le dashboard admin: ' . $e->getMessage());

            // Retourner des valeurs par défaut en cas d'erreur
            $stats = [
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

            $roleStats = [];
            $recentUsers = collect();
            $presencesByDay = collect();
            $alertes = [];

            return view('admin.dashboard', compact('stats', 'roleStats', 'recentUsers', 'presencesByDay', 'alertes'))
                ->with('error', 'Erreur lors du chargement des données. Veuillez réessayer.');
        }
    }

    /**
     * Gestion des utilisateurs
     */
    public function usersIndex(Request $request)
    {
        $selectedRole = $request->get('role');
        $search = $request->get('search');
        $filter = $request->get('filter');
        $query = \App\Models\User::query();

        if ($selectedRole) {
            $query->where('role', $selectedRole);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%$search%")
                  ->orWhere('prenom', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%") ;
            });
        }

        $users = $query->with(['classes', 'presences'])->get();

        // Appliquer le filtre pour les étudiants à faible taux de présence
        if ($filter === 'faible_taux' && $selectedRole === 'etudiant') {
            $users = $users->filter(function($user) {
                if ($user->role !== 'etudiant') return false;

                // Calculer le taux de présence pour cet étudiant
                $totalPresences = $user->presences->count();
                if ($totalPresences === 0) return false; // Pas de présences enregistrées

                $presencesPresentes = $user->presences->where('statut', 'present')->count();
                $tauxPresence = ($presencesPresentes / $totalPresences) * 100;

                return $tauxPresence < 60; // Retourner seulement les étudiants avec < 60%
            });
        }

        // Organiser les utilisateurs par rôle pour l'affichage existant
        $usersByRole = $users->groupBy('role');

        // Statistiques par rôle
        $roleStats = [];
        foreach ($usersByRole as $role => $usersGroup) {
            $roleStats[$role] = $usersGroup->count();
        }

        return view('admin.users.index', compact('usersByRole', 'roleStats', 'selectedRole', 'filter'));
    }

    public function usersCreate()
    {
        $classes = \App\Models\Classe::all();
        $roles = ['admin', 'coordinateur', 'enseignant', 'etudiant', 'parent'];
        return view('admin.users.create', compact('classes', 'roles'));
    }

    public function usersStore(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,coordinateur,enseignant,etudiant,parent',
            'classe_id' => 'required_if:role,etudiant|nullable|exists:classes,id',
            // 'filiere_id' => 'nullable|exists:filieres,id', // décommente si tu ajoutes la filière
            'photo' => 'nullable|image|max:2048',
            'classes' => 'nullable|array', // pour coordinateur
            'classes.*' => 'nullable|exists:classes,id',
            'enfants' => 'nullable|array', // pour parent
            'enfants.*' => 'exists:users,id',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
        }

        $user = \App\Models\User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => $request->role,
            'classe_id' => $request->role === 'etudiant' ? $request->classe_id : null,
            // 'filiere_id' => $request->role === 'etudiant' ? $request->filiere_id : null, // décommente si tu ajoutes la filière
            'photo' => $photoPath,
        ]);

        // Attribution automatique de la classe à l'étudiant (table pivot)
        if ($request->role === 'etudiant' && $request->filled('classe_id')) {
            $user->classes()->sync([$request->classe_id]);
        }

        // Attribution automatique des classes au coordinateur (table pivot)
        if ($request->role === 'coordinateur' && $request->filled('classes')) {
            $user->classes()->sync($request->classes);
        }

        // Attribution automatique des enfants au parent (table pivot)
        if ($request->role === 'parent' && $request->filled('enfants')) {
            $user->enfants()->sync($request->enfants);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès ! Email : ' . $request->email . ' | Mot de passe : ' . $request->password);
    }

    public function usersEdit(User $user)
    {
        $classes = Classe::all();
        $roles = ['admin', 'coordinateur', 'enseignant', 'etudiant', 'parent'];

        // Charger les relations nécessaires
        $user->load(['classes', 'enfants']);

        // Récupérer les étudiants avec leurs classes pour la sélection des enfants
        $etudiants = User::where('role', 'etudiant')
            ->with(['classes'])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('admin.users.edit', compact('user', 'classes', 'roles', 'etudiants'));
    }

    public function usersUpdate(Request $request, User $user)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,coordinateur,enseignant,etudiant,parent',
            'classe_id' => 'nullable|exists:classes,id',
            'classes' => 'nullable|array',
            'classes.*' => 'exists:classes,id',
            'password' => 'nullable|string|min:8',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'enfants' => 'nullable|array',
            'enfants.*' => 'exists:users,id',
        ]);

        // Mettre à jour les informations de base
        $user->update($request->only(['nom', 'prenom', 'email', 'role']));

        // Gestion du mot de passe
        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        // Gestion de l'upload de la photo
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Sauvegarder la nouvelle photo
            $photoPath = $request->file('photo')->store('users/photos', 'public');
            $user->update(['photo' => $photoPath]);
        }

        // Gestion des relations selon le rôle
        if ($request->role === 'etudiant') {
            // Pour les étudiants, une seule classe
            if ($request->filled('classe_id')) {
                $user->classes()->sync([$request->classe_id]);
            } else {
                $user->classes()->detach();
            }
        } elseif ($request->role === 'coordinateur') {
            // Pour les coordinateurs, plusieurs classes possibles
            if ($request->filled('classes')) {
                $user->classes()->sync($request->classes);
            } else {
                $user->classes()->detach();
            }
        } elseif ($request->role === 'parent') {
            // Assigner les enfants
            if ($request->filled('enfants')) {
                $user->enfants()->sync($request->enfants);
            } else {
                $user->enfants()->detach();
            }
        } else {
            // Pour admin et enseignant, nettoyer les relations
            $user->classes()->detach();
            $user->enfants()->detach();
        }

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour avec succès');
    }

    public function usersDestroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès');
    }

    /**
     * Gestion des classes
     */
    public function classesIndex(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort', 'nom');
        $direction = $request->get('direction', 'asc');
        $query = Classe::with(['coordinateurs', 'etudiants'])->withCount('users');
        if ($search) {
            $query->where('nom', 'like', "%$search%") ;
        }
        $classes = $query->orderBy($sort, $direction)->paginate(10)->appends($request->all());
        $coordinateurs = \App\Models\User::where('role', 'coordinateur')->get();
        return view('admin.classes.index', compact('classes', 'coordinateurs', 'search', 'sort', 'direction'));
    }

    public function assignCoordinateur(Request $request, $classeId)
    {
        $request->validate([
            'coordinateur_id' => 'required|exists:users,id',
        ]);
        $classe = \App\Models\Classe::findOrFail($classeId);

        // Récupérer le coordinateur à assigner
        $coordinateur = User::findOrFail($request->coordinateur_id);

        // Vérifier que c'est bien un coordinateur
        if ($coordinateur->role !== 'coordinateur') {
            return redirect()->route('admin.classes.index')->with('error', 'L\'utilisateur sélectionné n\'est pas un coordinateur.');
        }

        // Détacher uniquement les coordinateurs existants pour cette classe
        DB::table('classe_user')
            ->where('classe_id', $classe->id)
            ->whereIn('user_id', function($query) {
                $query->select('id')
                      ->from('users')
                      ->where('role', 'coordinateur');
            })
            ->delete();

        // Attacher le nouveau coordinateur s'il n'est pas déjà attaché
        $existe = DB::table('classe_user')
            ->where('classe_id', $classe->id)
            ->where('user_id', $coordinateur->id)
            ->exists();

        if (!$existe) {
            DB::table('classe_user')->insert([
                'classe_id' => $classe->id,
                'user_id' => $coordinateur->id,
                'annee_scolaire_id' => $classe->annee_scolaire_id
            ]);
        }

        return redirect()->route('admin.classes.index')->with('success', 'Coordinateur assigné avec succès.');
    }

    public function classesShow(Classe $classe)
    {
        // Précharger les relations
        $classe->load(['coordinateurs', 'etudiants', 'emploisDuTemps.module', 'emploisDuTemps.enseignant']);

        $now = \Carbon\Carbon::now();
        $lundi = $now->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
        $vendredi = $lundi->copy()->endOfWeek(\Carbon\Carbon::FRIDAY);

        // Filtrer et trier les emplois du temps pour la semaine en cours
        $emplois = $classe->emploisDuTemps
            ->filter(function($emploi) use ($lundi, $vendredi) {
                return $emploi->date_debut_semaine >= $lundi && $emploi->date_debut_semaine <= $vendredi;
            })
            ->sortBy(function($emploi) {
                return $emploi->date_debut_semaine . $emploi->jour_semaine . $emploi->heure_debut;
            })
            ->values(); // Réindexer le tableau

        return view('admin.classes.show', compact('classe', 'emplois'));
    }

    public function classesCreate()
    {
        return view('admin.classes.create');
    }

    public function classesStore(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:classes,nom',
            'niveau' => 'required|string|max:255',
            'capacite' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        Classe::create($request->all());
        return redirect()->route('admin.classes.index')->with('success', 'Classe créée avec succès');
    }

    public function classesEdit(Classe $classe)
    {
        return view('admin.classes.edit', compact('classe'));
    }

    public function classesUpdate(Request $request, Classe $classe)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:classes,nom,' . $classe->id,
            'niveau' => 'required|string|max:255',
            'capacite' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $classe->update($request->all());
        return redirect()->route('admin.classes.index')->with('success', 'Classe mise à jour avec succès');
    }

    public function classesDestroy(Classe $classe)
    {
        $classe->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Classe supprimée avec succès');
    }

    /**
     * Exporter la liste des étudiants d'une classe (Excel)
     */
    public function exportEtudiantsClasse($classeId)
    {
        $classe = \App\Models\Classe::with('etudiants')->findOrFail($classeId);
        $etudiants = $classe->etudiants;
        $exportData = $etudiants->map(function($etudiant) use ($classe) {
            return [
                'Nom' => $etudiant->nom,
                'Prénom' => $etudiant->prenom,
                'Email' => $etudiant->email,
                'Classe' => $classe->nom,
            ];
        });
        $filename = 'etudiants_classe_' . $classe->id . '_' . now()->format('Ymd_His') . '.xlsx';
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\GenericArrayExport($exportData, ['Nom', 'Prénom', 'Email', 'Classe']), $filename);
    }

    /**
     * Gestion des modules
     */
    public function modulesIndex(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort', 'nom');
        $direction = $request->get('direction', 'asc');
        $query = Module::query();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%$search%")
                  ->orWhere('code', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%") ;
            });
        }
        $modules = $query->orderBy($sort, $direction)->paginate(10)->appends($request->all());
        return view('admin.modules.index', compact('modules', 'search', 'sort', 'direction'));
    }

    public function modulesCreate()
    {
        return view('admin.modules.create');
    }

    public function modulesStore(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:modules,code',
            'description' => 'nullable|string',
        ]);

        Module::create($request->all());
        return redirect()->route('admin.modules.index')->with('success', 'Module créé avec succès');
    }

    public function modulesEdit(Module $module)
    {
        return view('admin.modules.edit', compact('module'));
    }

    public function modulesUpdate(Request $request, Module $module)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:modules,code,' . $module->id,
            'description' => 'nullable|string',
        ]);

        $module->update($request->all());
        return redirect()->route('admin.modules.index')->with('success', 'Module mis à jour avec succès');
    }

    public function modulesDestroy(Module $module)
    {
        $module->delete();
        return redirect()->route('admin.modules.index')->with('success', 'Module supprimé avec succès');
    }

    /**
     * Statistiques avancées
     */
    public function statistiques()
    {
        // Taux de présence par étudiant
        $presenceParEtudiant = User::where('role', 'etudiant')
            ->get()
            ->map(function($etudiant) {
                $total = $etudiant->presencesEtudiant()->count();
                $presents = $etudiant->presencesEtudiant()->whereIn('statut', ['present', 'justifie'])->count();
                $taux = $total > 0 ? round(($presents / $total) * 100, 1) : 0;
                return [
                    'nom' => $etudiant->prenom . ' ' . $etudiant->nom,
                    'taux' => $taux,
                ];
            });

        // Taux de présence par classe
        $presenceParClasse = Classe::with('etudiants.presencesEtudiant')->get()->map(function($classe) {
            $etudiants = $classe->etudiants;
            $total = $etudiants->sum(function($e) { return $e->presencesEtudiant->count(); });
            $presents = $etudiants->sum(function($e) { return $e->presencesEtudiant->whereIn('statut', ['present', 'justifie'])->count(); });
            $taux = $total > 0 ? round(($presents / $total) * 100, 1) : 0;
            return [
                'nom' => $classe->nom,
                'taux' => $taux,
            ];
        });

        // Volume de cours par type
        $volumeCours = \App\Models\Seance::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->get()
            ->map(function($row) {
                return [
                    'type' => $row->type,
                    'total' => $row->total,
                ];
            });

        return view('admin.statistiques', compact('presenceParEtudiant', 'presenceParClasse', 'volumeCours'));
    }

    /**
     * Configuration système
     */
    public function configuration()
    {
        return view('admin.configuration');
    }

    public function configurationUpdate(Request $request)
    {
        // Mise à jour de la configuration système
        // Ici tu peux ajouter la logique pour sauvegarder les paramètres

        return redirect()->route('admin.configuration')->with('success', 'Configuration mise à jour avec succès');
    }

    /**
     * Logs système
     */
    public function logs()
    {
        // Récupération des logs système
        $logs = [];
        $logFile = storage_path('logs/laravel.log');

        if (file_exists($logFile)) {
            $logs = array_slice(file($logFile), -100); // 100 dernières lignes
        }

        return view('admin.logs', compact('logs'));
    }



    /**
     * Annuler un emploi du temps (admin)
     */
    public function annuler(Request $request, $emploi)
    {
        $emploi = \App\Models\EmploiDuTemps::findOrFail($emploi);
        $emploi->statut = 'annule';
        $emploi->save();
        return redirect()->route('admin.emplois.index')->with('success', 'Emploi du temps annulé avec succès.');
    }

    /**
     * Afficher la page de gestion des promotions
     */
    public function promotions()
    {
        $classes = Classe::with(['users' => function($query) {
            $query->where('role', 'etudiant');
        }])->get();

        $promotions = [];
        $diplomes = [];

        foreach ($classes as $classe) {
            $niveau = $this->extraireNiveau($classe->nom);

            if ($niveau && in_array($niveau, ['B1', 'B2', 'B3'])) {
                $nouveauNiveau = $niveau === 'B1' ? 'B2' : ($niveau === 'B2' ? 'B3' : 'DIPLOME');

                $etudiants = $classe->users;

                if ($nouveauNiveau === 'DIPLOME') {
                    $diplomes[] = [
                        'classe' => $classe,
                        'etudiants' => $etudiants,
                        'niveau' => $niveau
                    ];
                } else {
                    $nouvelleClasse = $this->trouverNouvelleClasse($classe->nom, $nouveauNiveau);

                    if ($nouvelleClasse) {
                        $promotions[] = [
                            'classe_actuelle' => $classe,
                            'classe_destination' => $nouvelleClasse,
                            'etudiants' => $etudiants,
                            'niveau_actuel' => $niveau,
                            'niveau_destination' => $nouveauNiveau
                        ];
                    }
                }
            }
        }

        return view('admin.promotions', compact('promotions', 'diplomes'));
    }

    /**
     * Effectuer les promotions
     */
    public function effectuerPromotions(Request $request)
    {
        $request->validate([
            'promotions' => 'required|array',
            'promotions.*.etudiant_id' => 'required|exists:users,id',
            'promotions.*.nouvelle_classe_id' => 'required|exists:classes,id',
            'annee' => 'required|integer|min:2020|max:2030'
        ]);

        DB::beginTransaction();

        try {
            $promotionsEffectuees = 0;
            $diplomesDelivres = 0;

            foreach ($request->promotions as $promotion) {
                $etudiant = User::find($promotion['etudiant_id']);
                $nouvelleClasse = Classe::find($promotion['nouvelle_classe_id']);

                if ($promotion['nouvelle_classe_id'] === 'DIPLOME') {
                    // L'étudiant devient diplômé
                    $etudiant->classes()->detach();
                    $etudiant->update([
                        'statut_promotion' => 'diplome',
                        'annee_promotion' => $request->annee,
                        'date_diplome' => now()
                    ]);
                    $diplomesDelivres++;
                } else {
                    // L'étudiant change de classe
                    $ancienneClasse = $etudiant->classes()->first();

                    if ($ancienneClasse) {
                        $etudiant->classes()->detach($ancienneClasse->id);
                    }

                    $etudiant->classes()->attach($nouvelleClasse->id, [
                        'annee_scolaire_id' => $this->getAnneeScolaireId($request->annee),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);

                    $etudiant->update([
                        'statut_promotion' => 'promu',
                        'annee_promotion' => $request->annee,
                        'ancienne_classe' => $ancienneClasse ? $ancienneClasse->nom : null,
                        'nouvelle_classe' => $nouvelleClasse->nom
                    ]);

                    $promotionsEffectuees++;
                }
            }

            DB::commit();

            return redirect()->route('admin.promotions')
                ->with('success', "Promotion terminée : {$promotionsEffectuees} promotions, {$diplomesDelivres} diplômés");

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('admin.promotions')
                ->with('error', 'Erreur lors de la promotion : ' . $e->getMessage());
        }
    }

    /**
     * Extraire le niveau d'une classe (B1, B2, B3)
     */
    private function extraireNiveau($nomClasse)
    {
        if (preg_match('/B(\d)/', $nomClasse, $matches)) {
            return 'B' . $matches[1];
        }
        return null;
    }

    /**
     * Trouver la nouvelle classe pour un niveau donné
     */
    private function trouverNouvelleClasse($ancienneClasse, $nouveauNiveau)
    {
        $nouvelleClasse = preg_replace('/B\d/', $nouveauNiveau, $ancienneClasse);
        return Classe::where('nom', $nouvelleClasse)->first();
    }

    /**
     * Obtenir l'ID de l'année scolaire
     */
    private function getAnneeScolaireId($annee)
    {
        // Logique pour récupérer ou créer l'année scolaire
        return 1; // Valeur par défaut
    }

    /**
     * Afficher la page de passation annuelle
     */
    public function passationAnnuelle()
    {
        $anneeActuelle = Carbon::now()->year;
        $anneePrecedente = $anneeActuelle - 1;

        // Statistiques de l'année précédente
        $statsAnneePrecedente = [
            'emplois' => EmploiDuTemps::whereYear('created_at', $anneePrecedente)->count(),
            'seances' => Seance::whereYear('date_debut', $anneePrecedente)->count(),
            'presences' => Presence::whereHas('seance', function($query) use ($anneePrecedente) {
                $query->whereYear('date_debut', $anneePrecedente);
            })->count(),
            'etudiants' => User::where('role', 'etudiant')
                ->where('annee_promotion', $anneePrecedente)
                ->count()
        ];

        // Classes et promotions prévues
        $classes = Classe::with(['users' => function($query) {
            $query->where('role', 'etudiant');
        }])->get();

        $promotions = [];
        $diplomes = [];

        foreach ($classes as $classe) {
            $niveau = $this->extraireNiveau($classe->nom);

            if ($niveau && in_array($niveau, ['B1', 'B2', 'B3'])) {
                $nouveauNiveau = $niveau === 'B1' ? 'B2' : ($niveau === 'B2' ? 'B3' : 'DIPLOME');
                $etudiants = $classe->users;

                if ($nouveauNiveau === 'DIPLOME') {
                    $diplomes[] = [
                        'classe' => $classe,
                        'etudiants' => $etudiants,
                        'niveau' => $niveau
                    ];
                } else {
                    $nouvelleClasse = $this->trouverNouvelleClasse($classe->nom, $nouveauNiveau);

                    if ($nouvelleClasse) {
                        $promotions[] = [
                            'classe_actuelle' => $classe,
                            'classe_destination' => $nouvelleClasse,
                            'etudiants' => $etudiants,
                            'niveau_actuel' => $niveau,
                            'niveau_destination' => $nouveauNiveau
                        ];
                    }
                }
            }
        }

        return view('admin.passation-annuelle', compact(
            'anneeActuelle',
            'anneePrecedente',
            'statsAnneePrecedente',
            'promotions',
            'diplomes'
        ));
    }

    /**
     * Effectuer la passation annuelle
     */
    public function effectuerPassationAnnuelle(Request $request)
    {
        $request->validate([
            'annee' => 'required|integer|min:2020|max:2030',
            'actions' => 'required|array',
            'actions.promotions' => 'boolean',
            'actions.archivage' => 'boolean',
            'actions.reinitialisation' => 'boolean'
        ]);

        $annee = $request->annee;
        $actions = $request->actions;

        DB::beginTransaction();

        try {
            // 1. Créer la nouvelle année scolaire
            $this->creerAnneeScolaire($annee);

            // 2. Promouvoir les étudiants si demandé
            if ($actions['promotions'] ?? false) {
                $this->effectuerPromotions($annee);
            }

            // 3. Archiver les données si demandé
            if ($actions['archivage'] ?? false) {
                $this->archiverDonneesAnnee($annee - 1);
            }

            // 4. Réinitialiser les emplois du temps si demandé
            if ($actions['reinitialisation'] ?? false) {
                $this->reinitialiserEmploisDuTemps($annee);
            }

            DB::commit();

            return redirect()->route('admin.passation-annuelle')
                ->with('success', "Passation annuelle {$annee} effectuée avec succès!");

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('admin.passation-annuelle')
                ->with('error', 'Erreur lors de la passation : ' . $e->getMessage());
        }
    }

    /**
     * Créer une nouvelle année scolaire
     */
    private function creerAnneeScolaire($annee)
    {
        $nomAnnee = "{$annee}-" . ($annee + 1);
        $anneeScolaire = AnneeScolaire::where('nom', $nomAnnee)->first();

        if (!$anneeScolaire) {
            AnneeScolaire::create([
                'nom' => $nomAnnee,
                'date_debut' => Carbon::create($annee, 9, 1),
                'date_fin' => Carbon::create($annee + 1, 6, 30),
                'est_actif' => true
            ]);
        }
    }

    /**
     * Archiver les données d'une année
     */
    private function archiverDonneesAnnee($annee)
    {
        // Archiver les emplois du temps
        EmploiDuTemps::whereYear('created_at', $annee)
            ->update(['est_archive' => true]);

        // Archiver les séances
        Seance::whereYear('date_debut', $annee)
            ->update(['est_archive' => true]);

        // Archiver les présences
        Presence::whereHas('seance', function($query) use ($annee) {
            $query->whereYear('date_debut', $annee);
        })->update(['est_archive' => true]);
    }

    /**
     * Réinitialiser les emplois du temps pour une année
     */
    private function reinitialiserEmploisDuTemps($annee)
    {
        // Désactiver les emplois du temps actuels
        EmploiDuTemps::where('est_actif', true)
            ->update(['est_actif' => false]);

        // Créer de nouveaux emplois du temps vides
        $classes = Classe::all();
        $anneeScolaireId = $this->getAnneeScolaireId($annee);

        foreach ($classes as $classe) {
            EmploiDuTemps::create([
                'classe_id' => $classe->id,
                'module_id' => null,
                'enseignant_id' => null,
                'jour_semaine' => 'lundi',
                'heure_debut' => '08:00:00',
                'heure_fin' => '12:00:00',
                'salle' => 'À définir',
                'type' => 'presentiel',
                'annee_scolaire_id' => $anneeScolaireId,
                'est_actif' => true,
                'est_archive' => false,
                'statut' => 'brouillon'
            ]);
        }
    }
}
