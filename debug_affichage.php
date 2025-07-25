<?php

require_once 'vendor/autoload.php';

// Charger l'application Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\EmploiDuTemps;
use App\Models\Classe;
use Carbon\Carbon;

echo "=== Debug affichage des emplois ===\n\n";

try {
    // Vérifier la classe B3DEV
    $classe = Classe::where('nom', 'B3DEV')->first();
    if (!$classe) {
        echo "❌ Classe B3DEV non trouvée\n";
        exit;
    }
    
    echo "✅ Classe B3DEV trouvée (ID: {$classe->id})\n\n";
    
    // Vérifier la semaine actuelle
    $dateDebut = Carbon::now()->startOfWeek()->format('Y-m-d');
    $dateFin = Carbon::now()->endOfWeek()->format('Y-m-d');
    echo "📅 Semaine actuelle: {$dateDebut} à {$dateFin}\n\n";
    
    // Vérifier TOUS les emplois de cette classe
    $tousEmplois = EmploiDuTemps::where('classe_id', $classe->id)->get();
    echo "📋 Tous les emplois pour B3DEV: {$tousEmplois->count()}\n";
    
    // Vérifier les emplois publiés de cette semaine
    $emploisSemaine = EmploiDuTemps::with(['module', 'enseignant'])
        ->where('classe_id', $classe->id)
        ->where('est_publie', true)
        ->whereDate('date_debut_semaine', $dateDebut)
        ->whereDate('date_fin_semaine', $dateFin)
        ->orderByRaw("FIELD(jour_semaine, 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi')")
        ->orderBy('heure_debut')
        ->get();
    
    echo "📋 Emplois publiés cette semaine: {$emploisSemaine->count()}\n\n";
    
    if ($emploisSemaine->count() > 0) {
        echo "📝 Détail des emplois de cette semaine:\n";
        foreach ($emploisSemaine as $emploi) {
            echo "- ID: {$emploi->id} | {$emploi->jour_semaine} {$emploi->heure_debut}-{$emploi->heure_fin} | {$emploi->module->nom} | Statut: {$emploi->statut} | Publié: " . ($emploi->est_publie ? 'Oui' : 'Non') . "\n";
        }
        echo "\n";
        
        // Grouper par jour comme dans la vue
        $emploisParJour = $emploisSemaine->groupBy('jour_semaine');
        echo "📊 Emplois groupés par jour:\n";
        foreach ($emploisParJour as $jour => $emploisJour) {
            echo "- {$jour}: {$emploisJour->count()} emplois\n";
            foreach ($emploisJour as $emploi) {
                echo "  * {$emploi->heure_debut}-{$emploi->heure_fin}: {$emploi->module->nom}\n";
            }
        }
        echo "\n";
        
        // Tester la logique du partial pour mercredi après-midi
        echo "🧪 Test logique pour mercredi après-midi:\n";
        $emploisMercredi = $emploisParJour->get('mercredi', collect());
        echo "- Emplois mercredi: {$emploisMercredi->count()}\n";
        
        foreach ($emploisMercredi as $emploi) {
            $heure = Carbon::parse($emploi->heure_debut);
            $isApresMidi = $heure->hour >= 13 && $heure->hour < 18;
            echo "- {$emploi->heure_debut}: heure={$heure->hour}, après-midi=" . ($isApresMidi ? 'Oui' : 'Non') . "\n";
        }
        
        // Chercher un créneau après-midi
        $creneauApresMidi = $emploisMercredi->first(function($c) {
            $heure = Carbon::parse($c->heure_debut);
            return $heure->hour >= 13 && $heure->hour < 18;
        });
        
        if ($creneauApresMidi) {
            echo "✅ Créneau après-midi trouvé: {$creneauApresMidi->heure_debut}-{$creneauApresMidi->heure_fin} - {$creneauApresMidi->module->nom}\n";
        } else {
            echo "❌ Aucun créneau après-midi trouvé pour mercredi\n";
        }
        
    } else {
        echo "❌ Aucun emploi publié pour cette semaine\n";
    }
    
    // Vérifier s'il y a des emplois non publiés
    $emploisNonPublies = EmploiDuTemps::where('classe_id', $classe->id)
        ->where('est_publie', false)
        ->whereDate('date_debut_semaine', $dateDebut)
        ->whereDate('date_fin_semaine', $dateFin)
        ->get();
    
    echo "\n📋 Emplois non publiés cette semaine: {$emploisNonPublies->count()}\n";
    if ($emploisNonPublies->count() > 0) {
        foreach ($emploisNonPublies as $emploi) {
            echo "- {$emploi->jour_semaine} {$emploi->heure_debut}-{$emploi->heure_fin}: {$emploi->module->nom} (Statut: {$emploi->statut})\n";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Fichier: " . $e->getFile() . "\n";
    echo "Ligne: " . $e->getLine() . "\n";
}

echo "\n=== Fin du debug ===\n"; 