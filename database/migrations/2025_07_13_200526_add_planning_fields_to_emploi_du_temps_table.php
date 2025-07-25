<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('emploi_du_temps', function (Blueprint $table) {
            // Champs pour la planification par semaine
            $table->date('date_debut_semaine')->nullable()->after('salle');
            $table->date('date_fin_semaine')->nullable()->after('date_debut_semaine');
            $table->integer('semaine_annee')->nullable()->after('date_fin_semaine');
            
            // Champs pour la publication et notification
            $table->boolean('est_publie')->default(false)->after('semaine_annee');
            $table->timestamp('date_publication')->nullable()->after('est_publie');
            $table->boolean('notifier_enseignant')->default(false)->after('date_publication');
            $table->timestamp('date_notification')->nullable()->after('notifier_enseignant');
            
            // Champs pour les commentaires et notes
            $table->text('commentaires')->nullable()->after('date_notification');
            $table->text('notes_enseignant')->nullable()->after('commentaires');
            
            // Statut de l'emploi du temps
            $table->enum('statut', ['brouillon', 'planifie', 'publie', 'annule'])->default('brouillon')->after('notes_enseignant');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emploi_du_temps', function (Blueprint $table) {
            $table->dropColumn([
                'date_debut_semaine',
                'date_fin_semaine', 
                'semaine_annee',
                'est_publie',
                'date_publication',
                'notifier_enseignant',
                'date_notification',
                'commentaires',
                'notes_enseignant',
                'statut'
            ]);
        });
    }
};
