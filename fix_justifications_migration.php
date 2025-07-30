<?php

require __DIR__.'/vendor/autoload.php';

use App\Models\Presence;
use App\Models\Justification;

// ID d'un coordinateur existant (à adapter si besoin)
$coordinateurId = 1;

$presences = Presence::where('justifie', true)
    ->whereDoesntHave('justification')
    ->get();

foreach ($presences as $p) {
    Justification::create([
        'presence_id' => $p->id,
        'coordinateur_id' => $coordinateurId,
        'raison' => 'Justification migrée',
        'fichier_justificatif' => null
    ]);
    echo "Justification créée pour présence #{$p->id}\n";
}

echo "Migration terminée.\n";
