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
        Schema::table('users', function (Blueprint $table) {
            // On s'assure d'abord que la contrainte n'existe pas déjà (optionnel mais propre)
            // Puis on ajoute la contrainte de cascade
            $table->foreign('sae_id')
                ->references('id')
                ->on('saes')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['sae_id']);
        });
    }
};
