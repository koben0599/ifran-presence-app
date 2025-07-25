<?php

require_once 'vendor/autoload.php';

use App\Models\User;
use Illuminate\Support\Facades\DB;

// Initialiser Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Test des statistiques par rôle ===\n\n";

// Compter les utilisateurs par rôle
$roleStats = User::select('role', DB::raw('count(*) as count'))
    ->groupBy('role')
    ->pluck('count', 'role')
    ->toArray();

echo "Statistiques par rôle :\n";
foreach ($roleStats as $role => $count) {
    echo "- $role: $count\n";
}

echo "\nStatistiques formatées pour le dashboard :\n";
echo "- Admins: " . ($roleStats['admin'] ?? 0) . "\n";
echo "- Coordinateurs: " . ($roleStats['coordinateur'] ?? 0) . "\n";
echo "- Enseignants: " . ($roleStats['enseignant'] ?? 0) . "\n";
echo "- Étudiants: " . ($roleStats['etudiant'] ?? 0) . "\n";
echo "- Parents: " . ($roleStats['parent'] ?? 0) . "\n";

echo "\nTest des routes de filtrage :\n";
echo "- Route pour admins: " . route('admin.users.index', ['role' => 'admin']) . "\n";
echo "- Route pour coordinateurs: " . route('admin.users.index', ['role' => 'coordinateur']) . "\n";
echo "- Route pour enseignants: " . route('admin.users.index', ['role' => 'enseignant']) . "\n";
echo "- Route pour étudiants: " . route('admin.users.index', ['role' => 'etudiant']) . "\n";
echo "- Route pour parents: " . route('admin.users.index', ['role' => 'parent']) . "\n"; 