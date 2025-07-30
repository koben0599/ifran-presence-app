<?php
// Script d'insertion d'un planning complet pour B1DEV avec tous types de cours
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$jours = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi'];
$types = ['présentiel','elearning','workshop'];
$classeId = 15; // B1DEV
$moduleId = 1; // Un module existant
$enseignantId = 10; // Un enseignant existant
$dateDebut = '2025-07-21';

// Insérer un emploi du temps publié pour la semaine
$emploiDuTempsId = DB::table('emploi_du_temps')->insertGetId([
    'classe_id' => $classeId,
    'date_debut_semaine' => $dateDebut,
    'est_publie' => 1,
    'created_at' => now(),
    'updated_at' => now(),
]);

foreach ($jours as $i => $jour) {
    foreach ([['09:00:00','12:00:00'],['14:00:00','18:00:00']] as $j => $creneau) {
        $type = $types[($i+$j)%3];
        DB::table('seances')->insert([
            'emploi_du_temps_id' => $emploiDuTempsId,
            'module_id' => $moduleId,
            'enseignant_id' => $enseignantId,
            'jour' => $jour,
            'heure_debut' => $creneau[0],
            'heure_fin' => $creneau[1],
            'salle' => 'Salle '.($i+1),
            'type' => $type,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
echo "Planning complet inséré pour B1DEV (présentiel, elearning, workshop) !\n";
