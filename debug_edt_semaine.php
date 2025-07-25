<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\EmploiDuTemps;
use Carbon\Carbon;

echo "=== Emplois du temps publiés et actifs (semaines à venir) ===\n\n";

$debut = Carbon::now()->startOfWeek();
$fin = Carbon::now()->addMonths(2)->endOfWeek();

$emplois = EmploiDuTemps::with(['classe', 'module', 'enseignant'])
    ->where('est_actif', true)
    ->where('est_publie', true)
    ->whereDate('date_debut_semaine', '>=', $debut)
    ->whereDate('date_debut_semaine', '<=', $fin)
    ->orderBy('date_debut_semaine')
    ->get();

if ($emplois->isEmpty()) {
    echo "Aucun emploi du temps publié et actif trouvé pour les semaines à venir.\n";
    exit;
}

foreach ($emplois as $emploi) {
    echo "ID: {$emploi->id} | Classe: {$emploi->classe->nom} | Module: {$emploi->module->nom} | Enseignant: {$emploi->enseignant->nom} | Jour: {$emploi->jour_semaine} | Heure: {$emploi->heure_debut}-{$emploi->heure_fin} | date_debut_semaine: {$emploi->date_debut_semaine} | date_fin_semaine: {$emploi->date_fin_semaine} | Statut: {$emploi->statut}\n";
}

echo "\n=== Fin ===\n"; 