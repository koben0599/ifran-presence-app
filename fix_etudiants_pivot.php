<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

// Démarrer le framework
$kernel->bootstrap();

$etudiants = User::where('role', 'etudiant')->whereNotNull('classe_id')->get();

$count = 0;
foreach ($etudiants as $etudiant) {
    $classeId = $etudiant->classe_id;
    $userId = $etudiant->id;
    // Vérifier si la liaison existe déjà
    $exists = DB::table('classe_user')
        ->where('user_id', $userId)
        ->where('classe_id', $classeId)
        ->exists();
    if (!$exists) {
        DB::table('classe_user')->insert([
            'user_id' => $userId,
            'classe_id' => $classeId,
        ]);
        $count++;
        echo "Ajouté: étudiant $userId à la classe $classeId\n";
    }
}
echo "Correction terminée. $count liaisons ajoutées dans la table pivot.\n";
