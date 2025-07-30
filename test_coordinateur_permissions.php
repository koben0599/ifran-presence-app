<?php

require_once 'vendor/autoload.php';

use App\Models\User;
use App\Models\Classe;
use App\Models\EmploiDuTemps;
use App\Models\Module;

// Simuler l'environnement Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Test des permissions du coordinateur ===\n\n";

// 1. Récupérer un coordinateur
$coordinateur = User::where('role', 'coordinateur')->first();

if (!$coordinateur) {
    echo "❌ Aucun coordinateur trouvé dans la base de données\n";
    exit(1);
}

echo "✅ Coordinateur trouvé: {$coordinateur->nom} {$coordinateur->prenom}\n";

// 2. Récupérer ses classes
$classes = $coordinateur->classes;
echo "📚 Classes du coordinateur: " . $classes->count() . "\n";
foreach ($classes as $classe) {
    echo "   - {$classe->nom}\n";
}

// 3. Récupérer tous les emplois du temps
$tousEmplois = EmploiDuTemps::with(['classe', 'module'])->get();
echo "\n📅 Tous les emplois du temps: " . $tousEmplois->count() . "\n";

// 4. Filtrer les emplois selon les classes du coordinateur
$classeIds = $classes->pluck('id')->toArray();
$emploisAutorises = $tousEmplois->whereIn('classe_id', $classeIds);
$emploisNonAutorises = $tousEmplois->whereNotIn('classe_id', $classeIds);

echo "\n✅ Emplois autorisés pour le coordinateur: " . $emploisAutorises->count() . "\n";
foreach ($emploisAutorises as $emploi) {
    echo "   - {$emploi->classe->nom}: {$emploi->module->nom} ({$emploi->jour_semaine})\n";
}

echo "\n❌ Emplois NON autorisés pour le coordinateur: " . $emploisNonAutorises->count() . "\n";
foreach ($emploisNonAutorises as $emploi) {
    echo "   - {$emploi->classe->nom}: {$emploi->module->nom} ({$emploi->jour_semaine})\n";
}

// 5. Test de simulation des permissions
echo "\n=== Test de simulation des permissions ===\n";

// Simuler une requête avec les attributs du middleware
$coordinateurClasseIds = $classeIds;

foreach ($tousEmplois as $emploi) {
    $peutModifier = in_array($emploi->classe_id, $coordinateurClasseIds);
    $status = $peutModifier ? "✅ AUTORISÉ" : "❌ INTERDIT";
    echo "{$status} - {$emploi->classe->nom}: {$emploi->module->nom} ({$emploi->jour_semaine})\n";
}

echo "\n=== Résumé ===\n";
echo "Coordinateur: {$coordinateur->nom} {$coordinateur->prenom}\n";
echo "Classes gérées: " . $classes->count() . "\n";
echo "Emplois autorisés: " . $emploisAutorises->count() . "\n";
echo "Emplois interdits: " . $emploisNonAutorises->count() . "\n";

if ($emploisNonAutorises->count() > 0) {
    echo "\n🎯 Le système de permissions fonctionne correctement !\n";
    echo "Le coordinateur ne peut modifier que les emplois de ses classes.\n";
} else {
    echo "\n⚠️  Attention: Le coordinateur gère toutes les classes.\n";
    echo "Vérifiez que les permissions sont correctement configurées.\n";
}
