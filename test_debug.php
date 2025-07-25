<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\EmploiDuTemps;
use App\Models\Classe;

echo "=== Test des données ===\n\n";

echo "Tous les emplois du temps:\n";
$all = EmploiDuTemps::all();
echo "Total: " . $all->count() . "\n";

echo "\nEmplois publiés:\n";
$published = EmploiDuTemps::where('est_publie', true)->get();
echo "Total publiés: " . $published->count() . "\n";

foreach($published as $emploi) {
    echo "- ID: {$emploi->id}, Classe: {$emploi->classe_id}, Jour: {$emploi->jour_semaine}, Heures: {$emploi->heure_debut}-{$emploi->heure_fin}, Semaine: {$emploi->date_debut_semaine} à {$emploi->date_fin_semaine}\n";
}

echo "\nClasses:\n";
$classes = Classe::all();
foreach($classes as $classe) {
    echo "- ID: {$classe->id}, Nom: {$classe->nom}\n";
}

echo "\n=== Fin du test ===\n"; 