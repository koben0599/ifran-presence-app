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
        // Statistiques générales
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

        // Ajouter les statistiques par rôle au tableau stats
        $stats['admins'] = $roleStats['admin'] ?? 0;
        $stats['coordinateurs'] = $roleStats['coordinateur'] ?? 0;
        $stats['enseignants'] = $roleStats['enseignant'] ?? 0;
        $stats['etudiants'] = $roleStats['etudiant'] ?? 0;
        $stats['parents'] = $roleStats['parent'] ?? 0;

        // Derniers utilisateurs créés
        $recentUsers = User::latest()->take(5)->get();

        // Derniers emplois du temps créés
        $recentEmplois = EmploiDuTemps::with('classe')->latest()->take(5)->get();

        // Présences par jour (7 derniers jours)
        $presencesByDay = Presence::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Récupérer les alertes globales (présence à risque, drop, etc.)
        $alertes = app(\App\Services\AlerteService::class)->getAlertesGlobales();

        return view('admin.dashboard', compact('stats', 'roleStats', 'recentUsers', 'recentEmplois', 'presencesByDay', 'alertes'));
    }

    /**
     * Gestion des utilisateurs
     */
    public function usersIndex(Request $request)
    {
        $selectedRole = $request->get('role');
        $search = $request->get('search');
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
        $users = $query->with('classe')->get();
        // Organiser les utilisateurs par rôle pour l'affichage existant
        $usersByRole = $users->groupBy('role');
        // Statistiques par rôle
        $roleStats = [];
        foreach ($usersByRole as $role => $usersGroup) {
            $roleStats[$role] = $usersGroup->count();
        }
        return view('admin.users.index', compact('usersByRole', 'roleStats', 'selectedRole'));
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

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès ! Email : ' . $request->email . ' | Mot de passe : ' . $request->password);
    }

    public function usersEdit(User $user)
    {
        $classes = Classe::all();
        $roles = ['admin', 'coordinateur', 'enseignant', 'etudiant', 'parent'];
        return view('admin.users.edit', compact('user', 'classes', 'roles'));
    }

    public function usersUpdate(Request $request, User $user)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,coordinateur,enseignant,etudiant,parent',
            'classe_id' => 'nullable|exists:classes,id',
            'password' => 'nullable|string|min:8',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user->update($request->only(['nom', 'prenom', 'email', 'role', 'classe_id']));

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

        // Détacher uniquement les coordinateurs existants pour cette classe (sans toucher aux étudiants)
        $classe->users()->wherePivot('classe_id', $classe->id)
            ->where('role', 'coordinateur')
            ->detach();

        // Attacher le nouveau coordinateur s'il n'est pas déjà attaché
        if (!$classe->coordinateurs->contains($request->coordinateur_id)) {
            $classe->users()->attach($request->coordinateur_id);
        }

        return redirect()->route('admin.classes.index')->with('success', 'Coordinateur assigné avec succès.');
    }

    public function classesShow(Classe $classe)
    {
        $classe->load(['coordinateurs', 'etudiants', 'emploisDuTemps']);
        return view('admin.classes.show', compact('classe'));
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
        // Statistiques détaillées
        $stats = [
            'users_by_role' => User::select('role', DB::raw('count(*) as count'))->groupBy('role')->get(),
            'presences_by_month' => Presence::select(DB::raw('MONTH(created_at) as month'), DB::raw('count(*) as count'))
                ->whereYear('created_at', date('Y'))
                ->groupBy('month')
                ->get(),
            'top_classes' => Classe::withCount('users')->orderBy('users_count', 'desc')->take(5)->get(),
            'recent_activity' => DB::table('presences')
                ->join('users', 'presences.etudiant_id', '=', 'users.id')
                ->select('users.nom', 'users.prenom', 'presences.created_at')
                ->latest('presences.created_at')
                ->take(10)
                ->get(),
        ];

        return view('admin.statistiques', compact('stats'));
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
     * Génération automatique d'emplois du temps
     */
    public function generateEmploisDuTemps(Request $request)
    {
        $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        // Logique de génération d'emplois du temps
        // Lundi à vendredi avec dates spécifiques

        return redirect()->back()->with('success', 'Emplois du temps générés avec succès');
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
}
