<?php

use Illuminate\Database\Capsule\Manager as DB;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Classe;
use App\Models\User;

echo "Ajout de 10 étudiants par classe...\n";

$classes = Classe::all();
foreach ($classes as $classe) {
    for ($i = 1; $i <= 10; $i++) {
        $email = 'etudiant' . $classe->id . '_' . $i . '@example.com';
        $etudiant = User::firstOrCreate(
            [
                'email' => $email
            ],
            [
                'nom' => 'Etudiant' . $i,
                'prenom' => 'Classe' . $classe->nom,
                'password' => bcrypt('password'),
                'role' => 'etudiant',
                'classe_id' => $classe->id,
            ]
        );
        // Associe l'étudiant à la classe via la table pivot
        $classe->etudiants()->syncWithoutDetaching([$etudiant->id]);
    }
    echo "Classe {$classe->nom} : OK\n";
}
echo "Terminé !\n"; 