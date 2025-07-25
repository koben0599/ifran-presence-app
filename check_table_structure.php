<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "=== Vérification de la structure de la table emploi_du_temps ===\n\n";

if (Schema::hasTable('emploi_du_temps')) {
    echo "✓ La table emploi_du_temps existe\n";
    
    $columns = Schema::getColumnListing('emploi_du_temps');
    echo "\nColonnes de la table :\n";
    foreach ($columns as $column) {
        echo "- $column\n";
    }
    
    echo "\nVérification des nouvelles colonnes :\n";
    echo "est_jour_ferie : " . (in_array('est_jour_ferie', $columns) ? "✓ Présent" : "✗ Absent") . "\n";
    echo "est_malentendu : " . (in_array('est_malentendu', $columns) ? "✓ Présent" : "✗ Absent") . "\n";
    echo "raison_suspension : " . (in_array('raison_suspension', $columns) ? "✓ Présent" : "✗ Absent") . "\n";
    
} else {
    echo "✗ La table emploi_du_temps n'existe pas\n";
}

echo "\n=== Fin de la vérification ===\n"; 