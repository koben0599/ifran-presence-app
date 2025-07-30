<?php

require_once 'vendor/autoload.php';

use App\Models\Seance;
use App\Models\Module;
use App\Models\Classe;
use App\Models\Enseignant;
use Carbon\Carbon;

// Récupérer les données nécessaires
$modules = Module::all();
$classes = Classe::all();
$enseignants = Enseignant::all();

if ($modules->isEmpty() || $classes->isEmpty() || $enseignants->isEmpty()) {
    echo "Erreur: Modules, classes ou enseignants manquants\n";
    exit;
}

// Créer des séances de test pour différents jours
$seances = [
    // Lundi 28/07/2025
    ['date' => '2025-07-28 09:00:00', 'module' => 'Développement Web', 'classe' => 'B1CREA'],
    ['date' => '2025-07-28 14:00:00', 'module' => 'Infographie', 'classe' => 'B1CREA'],

    // Mardi 29/07/2025
    ['date' => '2025-07-29 09:00:00', 'module' => 'Marketing Digital', 'classe' => 'B1CREA'],
    ['date' => '2025-07-29 14:00:00', 'module' => 'Vidéo et Animation', 'classe' => 'B1CREA'],

    // Mercredi 30/07/2025
    ['date' => '2025-07-30 09:00:00', 'module' => 'Base de données', 'classe' => 'B1CREA'],
    ['date' => '2025-07-30 14:00:00', 'module' => 'Design UI/UX', 'classe' => 'B1CREA'],

    // Jeudi 31/07/2025
    ['date' => '2025-07-31 09:00:00', 'module' => 'Programmation avancée', 'classe' => 'B1CREA'],
    ['date' => '2025-07-31 14:00:00', 'module' => 'Architecture logicielle', 'classe' => 'B1CREA'],

    // Vendredi 01/08/2025
    ['date' => '2025-08-01 09:00:00', 'module' => 'Gestion de projet', 'classe' => 'B1CREA'],
    ['date' => '2025-08-01 14:00:00', 'module' => 'Développement Mobile', 'classe' => 'B1CREA'],
];

foreach ($seances as $seanceData) {
    $module = $modules->where('nom', $seanceData['module'])->first();
    $classe = $classes->where('nom', $seanceData['classe'])->first();
    $enseignant = $enseignants->random();

    if ($module && $classe) {
        Seance::create([
            'module_id' => $module->id,
            'classe_id' => $classe->id,
            'enseignant_id' => $enseignant->id,
            'date_debut' => $seanceData['date'],
            'date_fin' => Carbon::parse($seanceData['date'])->addHours(3),
            'type' => 'elearning',
            'salle' => 'Salle ' . rand(101, 205),
            'etat' => 'planifie'
        ]);

        echo "Séance créée: {$seanceData['module']} - {$seanceData['classe']} - {$seanceData['date']}\n";
    }
}

echo "Séances de test créées avec succès!\n";
