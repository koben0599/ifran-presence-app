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
            $table->boolean('est_jour_ferie')->default(false)->after('statut');
            $table->boolean('est_malentendu')->default(false)->after('est_jour_ferie');
            $table->text('raison_suspension')->nullable()->after('est_malentendu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emploi_du_temps', function (Blueprint $table) {
            $table->dropColumn(['est_jour_ferie', 'est_malentendu', 'raison_suspension']);
        });
    }
};
