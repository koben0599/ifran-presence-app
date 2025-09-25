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
        Schema::table('seances', function (Blueprint $table) {
            $table->foreignId('emploi_id')->nullable()->constrained('emploi_du_temps')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('seances', function (Blueprint $table) {
            $table->dropForeign(['emploi_id']);
            $table->dropColumn('emploi_id');
        });
    }
};
