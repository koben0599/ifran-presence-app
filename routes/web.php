<?php



use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CoordinateurController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\EmploiDuTempsController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\JustificationController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\ParentController;

// Authentification Laravel
Auth::routes(['register' => false]);

// Route d'inscription personnalisée
Route::get('register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Redirection après login selon le rôle
Route::get('/home', function() {
    return redirect('/');
})->name('home');

// Route racine avec redirection intelligente
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isEnseignant()) {
            return redirect()->route('enseignant.dashboard');
        } elseif ($user->isCoordinateur()) {
            return redirect()->route('coordinateur.index');
        } elseif ($user->isEtudiant()) {
            return redirect()->route('etudiant.absences');
        } elseif ($user->isParent()) {
            return redirect()->route('parent.dashboard');
        }
    }
    return redirect()->route('login');
});

// Routes Admin
Route::prefix('admin')->as('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Redirection de la racine admin vers le dashboard
    Route::get('/', function() {
        return redirect()->route('admin.dashboard');
    });

    // Tableau de bord
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Gestion des utilisateurs
    Route::get('users', [AdminController::class, 'usersIndex'])->name('users.index');
    Route::get('users/create', [AdminController::class, 'usersCreate'])->name('users.create');
    Route::post('users', [AdminController::class, 'usersStore'])->name('users.store');
    Route::get('users/{user}/edit', [AdminController::class, 'usersEdit'])->name('users.edit');
    Route::put('users/{user}', [AdminController::class, 'usersUpdate'])->name('users.update');
    Route::delete('users/{user}', [AdminController::class, 'usersDestroy'])->name('users.destroy');

    // Gestion des classes
    Route::get('classes', [AdminController::class, 'classesIndex'])->name('classes.index');
    Route::get('classes/create', [AdminController::class, 'classesCreate'])->name('classes.create');
    Route::post('classes', [AdminController::class, 'classesStore'])->name('classes.store');
    Route::get('classes/{classe}', [AdminController::class, 'classesShow'])->name('classes.show');
    Route::get('classes/{classe}/edit', [AdminController::class, 'classesEdit'])->name('classes.edit');
    Route::put('classes/{classe}', [AdminController::class, 'classesUpdate'])->name('classes.update');
    Route::delete('classes/{classe}', [AdminController::class, 'classesDestroy'])->name('classes.destroy');
    Route::post('classes/{classe}/assign-coordinateur', [AdminController::class, 'assignCoordinateur'])->name('classes.assignCoordinateur');

    // Gestion des modules
    Route::get('modules', [AdminController::class, 'modulesIndex'])->name('modules.index');
    Route::get('modules/create', [AdminController::class, 'modulesCreate'])->name('modules.create');
    Route::post('modules', [AdminController::class, 'modulesStore'])->name('modules.store');
    Route::get('modules/{module}/edit', [AdminController::class, 'modulesEdit'])->name('modules.edit');
    Route::put('modules/{module}', [AdminController::class, 'modulesUpdate'])->name('modules.update');
    Route::delete('modules/{module}', [AdminController::class, 'modulesDestroy'])->name('modules.destroy');

    // Statistiques avancées
    Route::get('statistiques', [StatistiqueController::class, 'index'])->name('statistiques');

    // Configuration système
    Route::get('configuration', [AdminController::class, 'configuration'])->name('configuration');
    Route::post('configuration', [AdminController::class, 'configurationUpdate'])->name('configuration.update');

    // Logs système
    Route::get('logs', [AdminController::class, 'logs'])->name('logs');

    // Génération d'emplois du temps


    // Gestion des années scolaires
    Route::resource('annees-scolaires', \App\Http\Controllers\Admin\AnneeScolaireController::class);
    Route::post('annees-scolaires/{anneeScolaire}/activate', [\App\Http\Controllers\Admin\AnneeScolaireController::class, 'activate'])->name('annees-scolaires.activate');
    Route::get('annees-scolaires/active', [\App\Http\Controllers\Admin\AnneeScolaireController::class, 'getActive'])->name('annees-scolaires.active');

    // Emplois du temps et exports (existants)
    Route::resource('emplois', EmploiDuTempsController::class)->except(['show']);
    Route::post('emplois/store-semaine', [EmploiDuTempsController::class, 'storeSemaine'])->name('emplois.store-semaine');
    Route::post('emplois/{emploi}/publier', [EmploiDuTempsController::class, 'publierEmploiDuTemps'])->name('emplois.publier');
    Route::post('emplois/publier-semaine', [EmploiDuTempsController::class, 'publierSemaine'])->name('emplois.publier-semaine');
    Route::post('emplois/generer-seances-from-edt', [EmploiDuTempsController::class, 'genererSeancesFromEmploiDuTemps'])->name('emplois.generer-seances-from-edt');
    Route::get('exports', [ExportController::class, 'index'])->name('exports.index');

    // Emploi du temps par enseignant
    Route::get('emploi-du-temps-enseignant/{enseignant?}', [EmploiDuTempsController::class, 'emploiDuTempsEnseignantSpecifique'])->name('emploi-du-temps-enseignant');
});

// Routes Coordinateur avec fonctionnalités avancées
Route::prefix('coordinateur')->as('coordinateur.')->middleware(['auth', 'coordinateur', 'coordinateur.classe'])->group(function () {
    // Gestion des emplois du temps (même contrôleur que admin)
    Route::resource('emplois', EmploiDuTempsController::class)->except(['show']);
    Route::post('emplois/store-semaine', [EmploiDuTempsController::class, 'storeSemaine'])->name('emplois.store-semaine');
    Route::post('emplois/{emploi}/publier', [EmploiDuTempsController::class, 'publierEmploiDuTemps'])->name('emplois.publier');
    Route::post('emplois/publier-semaine', [EmploiDuTempsController::class, 'publierSemaine'])->name('emplois.publier-semaine');
    Route::post('emplois/generer-seances-from-edt', [EmploiDuTempsController::class, 'genererSeancesFromEmploiDuTemps'])->name('emplois.generer-seances-from-edt');
    Route::post('emplois/generer-seances', [EmploiDuTempsController::class, 'genererSeancesSemaine'])->name('emplois.generer-seances');

    // Gestion des séances (annuler/reporter)
    Route::post('seances/{seance}/annuler', [CoordinateurController::class, 'annuler'])->name('seances.annuler');
    Route::post('seances/{seance}/reporter', [CoordinateurController::class, 'reporter'])->name('seances.reporter');

    // Gestion des séances (CRUD)
    Route::resource('seances', CoordinateurController::class)->except(['index', 'destroy']);

    // Gestion des absences
    Route::get('absences', [CoordinateurController::class, 'absences'])->name('absences');
    Route::post('absences/{presence}/justifier', [CoordinateurController::class, 'justifierAbsence'])->name('absences.justifier');

    // Mes classes
    Route::get('mes-classes', [CoordinateurController::class, 'mesClasses'])->name('mes-classes');

    // Saisie des présences
    Route::get('presences/learning', [CoordinateurController::class, 'saisirPresencesLearning'])->name('presences.learning');
    Route::get('presences/workshop', [CoordinateurController::class, 'saisirPresencesWorkshop'])->name('presences.workshop');
    Route::post('presences/enregistrer', [CoordinateurController::class, 'enregistrerPresences'])->name('presences.enregistrer');

    // Statistiques
    Route::get('statistiques', [StatistiqueController::class, 'index'])->name('statistiques');

    // Justifications
    Route::get('justifications/{justification}', [JustificationController::class, 'show'])->name('justifications.show');

    // Alertes
    Route::get('alertes', [AlerteController::class, 'index'])->name('alertes');

    // Emploi du temps par enseignant
    Route::get('emploi-du-temps-enseignant/{enseignant?}', [EmploiDuTempsController::class, 'emploiDuTempsEnseignantSpecifique'])->name('emploi-du-temps-enseignant');
    // Nouvelle route pour le tableau de bord
    Route::get('dashboard', [CoordinateurController::class, 'dashboard'])->name('index');
    Route::get('emplois-semaine', [\App\Http\Controllers\CoordinateurController::class, 'emploisSemaine'])->name('emplois.semaine');

    // Gestion des présences par le coordinateur
    Route::get('presences-classe', [CoordinateurController::class, 'presencesClasse'])->name('presences.classe');
    Route::post('presences/{presence}/modifier', [CoordinateurController::class, 'modifierPresence'])->name('presences.modifier');
    Route::post('presences/{presence}/justifier', [CoordinateurController::class, 'justifierAbsenceCoordinateur'])->name('presences.justifier');
});

// Routes Enseignant
Route::prefix('enseignant')->middleware(['auth', 'enseignant'])->group(function () {
    Route::get('/', [EnseignantController::class, 'dashboard'])->name('enseignant.dashboard');
    Route::get('presences', [EnseignantController::class, 'presences'])->name('enseignant.presences');
    Route::get('seances', [EnseignantController::class, 'seances'])->name('enseignant.seances');
    Route::get('statistiques', [StatistiqueController::class, 'index'])->name('enseignant.statistiques');
    Route::get('emploi-du-temps', [EmploiDuTempsController::class, 'emploiDuTempsEnseignant'])->name('enseignant.emploi-du-temps');
    Route::get('planning-semaine', [EmploiDuTempsController::class, 'planningSemaine'])->name('enseignant.planning-semaine');
    Route::post('generer-seances', [EmploiDuTempsController::class, 'genererSeances'])->name('enseignant.generer-seances');
    Route::get('seances/{seance}/presences', [EnseignantController::class, 'saisirPresence'])
         ->name('presences.saisir');
    Route::post('seances/{seance}/presences', [EnseignantController::class, 'enregistrerPresence'])
         ->name('presences.enregistrer');
});

// Routes Étudiant
Route::prefix('etudiant')->as('etudiant.')->middleware(['auth', 'etudiant'])->group(function () {
    Route::get('dashboard', [App\Http\Controllers\EtudiantController::class, 'dashboard'])->name('dashboard');
    Route::get('emploi-du-temps', [App\Http\Controllers\EtudiantController::class, 'emploiDuTemps'])->name('emploi-du-temps');
    Route::get('emploi-du-temps/pdf', [App\Http\Controllers\EtudiantController::class, 'telechargerEmploiDuTempsPDF'])->name('emploi-du-temps.pdf');
    Route::get('absences', [EtudiantController::class, 'mesAbsences'])->name('absences');
    Route::get('statistiques', [StatistiqueController::class, 'index'])->name('statistiques');
    Route::get('statistiques-avancees', [StatistiqueController::class, 'statistiquesAvancees'])->name('statistiques-avancees');
});

// Routes Parent
Route::prefix('parent')->as('parent.')->middleware(['auth', 'parent'])->group(function () {
    Route::get('dashboard', [ParentController::class, 'dashboard'])->name('dashboard');
    Route::get('enfants', [ParentController::class, 'enfants'])->name('enfants');
    Route::get('absences', [ParentController::class, 'absencesEnfants'])->name('absences');
    Route::get('statistiques', [StatistiqueController::class, 'index'])->name('statistiques');

    // Redirection de la racine parent vers le dashboard
    Route::get('/', function() {
        return redirect()->route('parent.dashboard');
    });
});

// Routes générales pour l'emploi du temps (Admin et Coordinateur)
Route::middleware(['auth'])->group(function () {
    Route::resource('emplois', EmploiDuTempsController::class);
    Route::post('emplois/{emploi}/annuler', [EmploiDuTempsController::class, 'annuler'])->name('emplois.annuler');
    Route::post('emplois/{emploi}/reporter', [EmploiDuTempsController::class, 'reporter'])->name('emplois.reporter');
    Route::post('emplois/generer-seances', [EmploiDuTempsController::class, 'genererSeancesSemaine'])->name('emplois.generer-seances');
});

// Route publique pour l'emploi du temps (étudiants)
Route::get('/emploi-du-temps/{classe?}', [EmploiDuTempsController::class, 'emploiDuTempsPublic'])->name('emplois.public');

// Saisie des présences (enseignant et coordinateur)
Route::middleware(['auth'])->group(function () {
    Route::get('seances', [\App\Http\Controllers\PresenceController::class, 'index'])
        ->name('seances.index')
        ->middleware('can:viewAny,App\\Models\\Seance');
    Route::get('seances/{seance}/saisie', [\App\Http\Controllers\PresenceController::class, 'saisie'])
        ->name('seances.saisie')
        ->middleware('auth');
    Route::post('seances/{seance}/saisie', [\App\Http\Controllers\PresenceController::class, 'store'])
        ->name('seances.saisie.store')
        ->middleware('can:update,seance');
});

// Routes pour annuler et reporter une séance (admin et coordinateur)
Route::post('seances/{id}/annuler', [App\Http\Controllers\EmploiDuTempsController::class, 'annulerSeance'])->name('seances.annuler');
Route::post('seances/{id}/reporter', [App\Http\Controllers\EmploiDuTempsController::class, 'reporterSeance'])->name('seances.reporter');

// Routes Statistiques
Route::get('/statistiques', [StatistiqueController::class, 'index'])->name('statistiques.index')->middleware('auth');
Route::get('/statistiques/etudiant/{etudiant}', [StatistiqueController::class, 'show'])
     ->name('statistiques.etudiant')
     ->middleware('auth');

Route::get('/statistiques/classe/{classe}', [StatistiqueController::class, 'parClasse'])
    ->name('statistiques.classe');

// Routes Justifications
Route::middleware(['auth'])->group(function () {
    Route::get('justifications', [\App\Http\Controllers\JustificationController::class, 'index'])
        ->name('justifications.index')
        ->middleware('can:viewAny,App\\Models\\Justification');
    Route::get('justifications/{justification}', [\App\Http\Controllers\JustificationController::class, 'show'])
        ->name('justifications.show')
        ->middleware('can:view,justification');
    Route::post('justifications/{presence}', [\App\Http\Controllers\JustificationController::class, 'store'])
        ->name('justifications.store')
        ->middleware('can:create,App\\Models\\Justification');
});

// Export étudiants d'une classe
Route::get('admin/classes/{classe}/export-etudiants', [App\Http\Controllers\AdminController::class, 'exportEtudiantsClasse'])->name('admin.classes.exportEtudiants')->middleware('admin');

// Route pour annuler un emploi du temps (admin)
Route::patch('admin/emplois/{emploi}/annuler', [App\Http\Controllers\AdminController::class, 'annuler'])->name('admin.emplois.annuler');

// Routes pour les emplois du temps (manquantes précédemment)
Route::middleware(['auth'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/emplois', [EmploiDuTempsController::class, 'index'])->name('emplois.index');
        Route::get('/emplois/create', [EmploiDuTempsController::class, 'create'])->name('emplois.create');
        Route::post('/emplois', [EmploiDuTempsController::class, 'store'])->name('emplois.store');
        Route::get('/emplois/{emploi}', [EmploiDuTempsController::class, 'show'])->name('emplois.show');
        Route::get('/emplois/{emploi}/edit', [EmploiDuTempsController::class, 'edit'])->name('emplois.edit');
        Route::put('/emplois/{emploi}', [EmploiDuTempsController::class, 'update'])->name('emplois.update');
        Route::delete('/emplois/{emploi}', [EmploiDuTempsController::class, 'destroy'])->name('emplois.destroy');

        // Routes pour les promotions
        Route::get('/promotions', [AdminController::class, 'promotions'])->name('promotions');
        Route::post('/promotions/effectuer', [AdminController::class, 'effectuerPromotions'])->name('promotions.effectuer');

        // Routes pour la passation annuelle
        Route::get('/passation-annuelle', [AdminController::class, 'passationAnnuelle'])->name('passation-annuelle');
        Route::post('/passation-annuelle/effectuer', [AdminController::class, 'effectuerPassationAnnuelle'])->name('passation-annuelle.effectuer');
    });
});

// Saisie des présences e-learning et workshop pour le coordinateur
Route::get('/coordinateur/saisir-presences-learning', [\App\Http\Controllers\CoordinateurController::class, 'saisirPresencesLearning'])
    ->name('coordinateur.saisirPresencesLearning')
    ->middleware(['auth', 'coordinateur']);

Route::get('/coordinateur/saisir-presences-workshop', [\App\Http\Controllers\CoordinateurController::class, 'saisirPresencesWorkshop'])
    ->name('coordinateur.saisirPresencesWorkshop')
    ->middleware(['auth', 'coordinateur']);

Route::get('coordinateur/seances/{seance}/presences', [\App\Http\Controllers\CoordinateurController::class, 'saisirPresenceSeance'])
    ->name('coordinateur.seances.presences')
    ->middleware(['auth', 'coordinateur']);

// Route pour créer une séance à partir d'un emploi du temps
Route::post('coordinateur/emplois/{emploi}/creer-seance', [\App\Http\Controllers\CoordinateurController::class, 'creerSeanceFromEmploi'])
    ->name('coordinateur.emplois.creer-seance')
    ->middleware(['auth', 'coordinateur']);
