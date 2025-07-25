<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Test de la route admin.emplois.store-semaine ===\n\n";

try {
    $url = route('admin.emplois.store-semaine');
    echo "✓ Route trouvée\n";
    echo "URL : " . $url . "\n";
    echo "✓ Test réussi\n";
} catch (Exception $e) {
    echo "✗ Erreur : " . $e->getMessage() . "\n";
}

echo "\n=== Fin du test ===\n"; 