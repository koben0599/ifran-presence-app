<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Classe;
use App\Models\User;
use App\Models\AnneeScolaire;

class AddStudentsToEmptyClasses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'classes:add-students {--count=30 : Nombre d\'étudiants par classe} {--force : Forcer l\'ajout sans confirmation} {--dry-run : Afficher seulement l\'analyse sans ajouter}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ajouter des étudiants dans les classes vides';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = (int) $this->option('count');

        $this->info("=== AJOUT D'ÉTUDIANTS DANS LES CLASSES VIDES ===");

        // 1. Analyser la situation actuelle
        $this->info("\n📊 ANALYSE ACTUELLE :");
        $classes = Classe::withCount('etudiants')->get();

        $classesVides = [];
        $totalEtudiants = 0;

        foreach ($classes as $classe) {
            $this->line("- {$classe->nom}: {$classe->etudiants_count} étudiants");
            $totalEtudiants += $classe->etudiants_count;

            if ($classe->etudiants_count == 0) {
                $classesVides[] = $classe;
            }
        }

        $this->info("\n📈 TOTAL: {$totalEtudiants} étudiants dans toutes les classes");
        $this->warn("⚠️  Classes vides: " . count($classesVides));

        if (empty($classesVides)) {
            $this->info("\n✅ Toutes les classes ont déjà des étudiants.");
            return 0;
        }

        if ($this->option('dry-run')) {
            $this->info("\n=== MODE DRY-RUN ===");
            $this->info("Aucune modification effectuée. Utilisez --force pour procéder à l'ajout.");
            return 0;
        }

        // 2. Récupérer l'année scolaire active
        $anneeScolaireActive = AnneeScolaire::where('est_actif', true)->first();
        if (!$anneeScolaireActive) {
            $this->error("❌ Aucune année scolaire active trouvée.");
            return 1;
        }

        $this->info("\n📅 Année scolaire active: {$anneeScolaireActive->nom}");

        $this->info("\n=== PLAN D'AJOUT ===");
        $this->line("Pour chaque classe vide, nous allons :");
        $this->line("1. Créer {$count} étudiants avec des noms uniques");
        $this->line("2. Les assigner à la classe");
        $this->line("3. Les lier à l'année scolaire active");

        if (!$this->option('force')) {
            if (!$this->confirm("Voulez-vous procéder à l'ajout ?")) {
                $this->info("Opération annulée.");
                return 0;
            }
        }

        $this->info("\n=== CRÉATION DES ÉTUDIANTS ===");

        $etudiantsCrees = 0;

        foreach ($classesVides as $classe) {
            $this->info("\n🎓 Création d'étudiants pour la classe : {$classe->nom}");

            for ($i = 1; $i <= $count; $i++) {
                // Générer des noms et prénoms uniques
                $prenoms = ['Alex', 'Emma', 'Lucas', 'Léa', 'Hugo', 'Chloé', 'Jules', 'Alice', 'Louis', 'Jade',
                           'Paul', 'Inès', 'Antoine', 'Camille', 'Théo', 'Sarah', 'Nathan', 'Manon', 'Ethan', 'Lola',
                           'Tom', 'Clara', 'Raphaël', 'Eva', 'Arthur', 'Zoé', 'Adam', 'Nina', 'Maxime', 'Louise'];

                $noms = ['Martin', 'Bernard', 'Dubois', 'Thomas', 'Robert', 'Richard', 'Petit', 'Durand', 'Leroy', 'Moreau',
                        'Simon', 'Laurent', 'Lefebvre', 'Michel', 'Garcia', 'David', 'Bertrand', 'Roux', 'Vincent', 'Fournier',
                        'Morel', 'Girard', 'André', 'Lefèvre', 'Mercier', 'Dupont', 'Lambert', 'Bonnet', 'François', 'Martinez'];

                $prenom = $prenoms[array_rand($prenoms)];
                $nom = $noms[array_rand($noms)];

                // Créer un email unique
                $email = strtolower($prenom . '.' . $nom . $i . '@ifran.edu.ci');

                // Vérifier si l'email existe déjà
                while (User::where('email', $email)->exists()) {
                    $i++;
                    $email = strtolower($prenom . '.' . $nom . $i . '@ifran.edu.ci');
                }

                // Créer l'étudiant
                $etudiant = User::create([
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'email' => $email,
                    'password' => bcrypt('password123'), // Mot de passe par défaut
                    'role' => 'etudiant',
                ]);

                // Attacher l'étudiant à la classe
                DB::table('classe_user')->insert([
                    'user_id' => $etudiant->id,
                    'classe_id' => $classe->id,
                    'annee_scolaire_id' => $anneeScolaireActive->id
                ]);

                $etudiantsCrees++;
                $this->line("  ✅ Étudiant {$i}: {$prenom} {$nom} ({$email})");
            }
        }

        $this->info("\n=== VÉRIFICATION FINALE ===");

        // Vérifier le résultat
        $classesFinales = Classe::withCount('etudiants')->get();
        $totalEtudiantsFinal = 0;

        $this->info("📊 RÉSULTAT FINAL :");
        foreach ($classesFinales as $classe) {
            $this->line("- {$classe->nom}: {$classe->etudiants_count} étudiants");
            $totalEtudiantsFinal += $classe->etudiants_count;
        }

        $this->info("\n📈 TOTAL FINAL: {$totalEtudiantsFinal} étudiants");
        $this->info("🎓 Étudiants créés: {$etudiantsCrees}");

        $this->info("\n✅ Opération terminée !");
        $this->info("\n📝 NOTES :");
        $this->line("- Tous les étudiants ont le mot de passe par défaut : 'password123'");
        $this->line("- Les emails sont au format : prenom.nom@ifran.edu.ci");
        $this->line("- Les étudiants sont assignés à l'année scolaire active");

        return 0;
    }
}
