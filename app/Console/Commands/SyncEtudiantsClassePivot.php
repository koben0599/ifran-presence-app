<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SyncEtudiantsClassePivot extends Command
{
    protected $signature = 'sync:etudiants-classe-pivot';
    protected $description = "Synchronise les étudiants ayant un classe_id dans 'users' vers la table pivot 'classe_user'";

    public function handle()
    {
        $etudiants = User::where('role', 'etudiant')->whereNotNull('classe_id')->get();
        $count = 0;
        foreach ($etudiants as $etudiant) {
            // Vérifie si déjà dans la table pivot
            $exists = DB::table('classe_user')
                ->where('user_id', $etudiant->id)
                ->where('classe_id', $etudiant->classe_id)
                ->exists();
            if (!$exists) {
                DB::table('classe_user')->insert([
                    'user_id' => $etudiant->id,
                    'classe_id' => $etudiant->classe_id,
                ]);
                $count++;
            }
        }
        $this->info("Synchronisation terminée : $count étudiants ajoutés à la table pivot.");
    }
} 