<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            if (Schema::hasColumn('classes', 'coordinateur_id')) {
                $table->dropForeign(['coordinateur_id']);
                $table->dropColumn('coordinateur_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->unsignedBigInteger('coordinateur_id')->nullable();
            $table->foreign('coordinateur_id')->references('id')->on('users')->onDelete('set null');
        });
    }
}; 