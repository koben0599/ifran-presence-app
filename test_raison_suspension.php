<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\EmploiDuTemps;

echo "=== Test de la méthode getRaisonSuspensionAttribute ===\n\n";

try {
    // Récupérer un emploi du temps existant
    $emploi = EmploiDuTemps::first();
    
    if ($emploi) {
        echo "✓ Emploi du temps trouvé (ID: " . $emploi->id . ")\n";
        
        // Tester l'accès à la raison de suspension
        echo "Raison de suspension : " . ($emploi->raison_suspension ?? 'null') . "\n";
        echo "Est jour férié : " . ($emploi->est_jour_ferie ? 'Oui' : 'Non') . "\n";
        echo "Est malentendu : " . ($emploi->est_malentendu ? 'Oui' : 'Non') . "\n";
        
        echo "\n✓ Test réussi - Aucune erreur de boucle infinie\n";
    } else {
        echo "✗ Aucun emploi du temps trouvé dans la base de données\n";
    }
    
} catch (Exception $e) {
    echo "✗ Erreur : " . $e->getMessage() . "\n";
    echo "Fichier : " . $e->getFile() . "\n";
    echo "Ligne : " . $e->getLine() . "\n";
}

echo "\n=== Fin du test ===\n"; 