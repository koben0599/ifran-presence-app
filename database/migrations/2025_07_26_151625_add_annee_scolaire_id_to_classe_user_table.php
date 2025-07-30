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
        Schema::table('classe_user', function (Blueprint $table) {
            if (!Schema::hasColumn('classe_user', 'annee_scolaire_id')) {
                $table->foreignId('annee_scolaire_id')->nullable()->after('classe_id')->constrained('annees_scolaires')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('classe_user', function (Blueprint $table) {
            if (Schema::hasColumn('classe_user', 'annee_scolaire_id')) {
                $table->dropForeign(['annee_scolaire_id']);
                $table->dropColumn('annee_scolaire_id');
            }
        });
    }
};
