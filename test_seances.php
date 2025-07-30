<?php

require_once 'vendor/autoload.php';

use App\Models\Seance;
use Carbon\Carbon;

echo "Vérification des dates des séances:\n";

$seances = Seance::with(['module', 'classe'])
    ->whereBetween('date_debut', ['2025-07-28', '2025-08-01'])
    ->orderBy('date_debut')
    ->get();

foreach ($seances as $seance) {
    $date = Carbon::parse($seance->date_debut);
    echo sprintf(
        "ID: %d | Module: %s | Classe: %s | Date: %s | Jour: %s\n",
        $seance->id,
        $seance->module->nom ?? 'N/A',
        $seance->classe->nom ?? 'N/A',
        $date->format('d/m/Y H:i'),
        $date->format('l')
    );
}
