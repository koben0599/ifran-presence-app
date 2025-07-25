<?php

require_once 'vendor/autoload.php';

use App\Models\EmploiDuTemps;
use App\Models\Classe;
use App\Models\Module;
use App\Models\User;
use Carbon\Carbon;

// Simuler l'environnement Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Test de planification d'emploi du temps par semaine ===\n\n";

// Vérifier les données existantes
$classes = Classe::all();
$modules = Module::all();
$enseignants = User::where('role', 'enseignant')->get();

echo "Classes disponibles : " . $classes->count() . "\n";
foreach ($classes as $classe) {
    echo "- " . $classe->nom . "\n";
}

echo "\nModules disponibles : " . $modules->count() . "\n";
foreach ($modules as $module) {
    echo "- " . $module->code . " : " . $module->nom . "\n";
}

echo "\nEnseignants disponibles : " . $enseignants->count() . "\n";
foreach ($enseignants as $enseignant) {
    echo "- " . $enseignant->nom . " " . $enseignant->prenom . "\n";
}

// Vérifier les emplois du temps existants
$emploisExistants = EmploiDuTemps::all();
echo "\nEmplois du temps existants : " . $emploisExistants->count() . "\n";

// Afficher les nouveaux champs
echo "\n=== Nouveaux champs ajoutés ===\n";
echo "- est_jour_ferie : boolean\n";
echo "- est_malentendu : boolean\n";
echo "- raison_suspension : text\n";

// Test de création d'un emploi du temps avec jour férié
echo "\n=== Test de création d'emploi du temps ===\n";

if ($classes->count() > 0 && $modules->count() > 0 && $enseignants->count() > 0) {
    $classe = $classes->first();
    $module = $modules->first();
    $enseignant = $enseignants->first();
    
    $dateDebut = Carbon::now()->startOfWeek();
    $dateFin = Carbon::now()->endOfWeek();
    
    try {
        $emploi = EmploiDuTemps::create([
            'classe_id' => $classe->id,
            'module_id' => $module->id,
            'enseignant_id' => $enseignant->id,
            'jour_semaine' => 'lundi',
            'heure_debut' => '08:00',
            'heure_fin' => '12:00',
            'type' => 'presentiel',
            'salle' => 'Salle A101',
            'date_debut_semaine' => $dateDebut,
            'date_fin_semaine' => $dateFin,
            'semaine_annee' => $dateDebut->weekOfYear,
            'est_actif' => true,
            'statut' => 'planifie',
            'est_jour_ferie' => false,
            'est_malentendu' => false,
            'commentaires' => 'Test de création'
        ]);
        
        echo "✓ Emploi du temps créé avec succès (ID: " . $emploi->id . ")\n";
        
        // Test avec jour férié
        $emploiFerie = EmploiDuTemps::create([
            'classe_id' => $classe->id,
            'module_id' => $module->id,
            'enseignant_id' => $enseignant->id,
            'jour_semaine' => 'mardi',
            'heure_debut' => '08:00',
            'heure_fin' => '12:00',
            'type' => 'presentiel',
            'salle' => 'Salle A101',
            'date_debut_semaine' => $dateDebut,
            'date_fin_semaine' => $dateFin,
            'semaine_annee' => $dateDebut->weekOfYear,
            'est_actif' => true,
            'statut' => 'planifie',
            'est_jour_ferie' => true,
            'est_malentendu' => false,
            'raison_suspension' => 'Jour férié - 14 juillet'
        ]);
        
        echo "✓ Emploi du temps avec jour férié créé (ID: " . $emploiFerie->id . ")\n";
        
        // Test avec malentendu
        $emploiMalentendu = EmploiDuTemps::create([
            'classe_id' => $classe->id,
            'module_id' => $module->id,
            'enseignant_id' => $enseignant->id,
            'jour_semaine' => 'mercredi',
            'heure_debut' => '08:00',
            'heure_fin' => '12:00',
            'type' => 'presentiel',
            'salle' => 'Salle A101',
            'date_debut_semaine' => $dateDebut,
            'date_fin_semaine' => $dateFin,
            'semaine_annee' => $dateDebut->weekOfYear,
            'est_actif' => true,
            'statut' => 'planifie',
            'est_jour_ferie' => false,
            'est_malentendu' => true,
            'raison_suspension' => 'Malentendu - Enseignant indisponible'
        ]);
        
        echo "✓ Emploi du temps avec malentendu créé (ID: " . $emploiMalentendu->id . ")\n";
        
        // Tester les méthodes du modèle
        echo "\n=== Test des méthodes du modèle ===\n";
        echo "Emploi normal - isSuspendu(): " . ($emploi->isSuspendu() ? 'Oui' : 'Non') . "\n";
        echo "Emploi normal - statut: " . $emploi->statut_cours . "\n";
        echo "Emploi normal - couleur: " . $emploi->couleur_statut . "\n";
        
        echo "Emploi férié - isSuspendu(): " . ($emploiFerie->isSuspendu() ? 'Oui' : 'Non') . "\n";
        echo "Emploi férié - statut: " . $emploiFerie->statut_cours . "\n";
        echo "Emploi férié - couleur: " . $emploiFerie->couleur_statut . "\n";
        
        echo "Emploi malentendu - isSuspendu(): " . ($emploiMalentendu->isSuspendu() ? 'Oui' : 'Non') . "\n";
        echo "Emploi malentendu - statut: " . $emploiMalentendu->statut_cours . "\n";
        echo "Emploi malentendu - couleur: " . $emploiMalentendu->couleur_statut . "\n";
        
        echo "Emploi malentendu - raison: " . $emploiMalentendu->raison_suspension . "\n";
        
    } catch (Exception $e) {
        echo "✗ Erreur lors de la création : " . $e->getMessage() . "\n";
    }
} else {
    echo "✗ Données insuffisantes pour le test\n";
}

echo "\n=== Test terminé ===\n"; 