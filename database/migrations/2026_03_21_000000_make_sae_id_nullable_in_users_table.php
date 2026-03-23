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
            // Supprimer la contrainte existante pour pouvoir modifier la colonne
            $table->dropForeign(['sae_id']);
            
            // Rendre nullable
            $table->unsignedBigInteger('sae_id')->nullable()->change();
            
            // Remettre la contrainte
            $table->foreign('sae_id')->references('id')->on('saes')->cascadeOnDelete();
            
            // Ajouter le champ pour la demande
            $table->foreignId('requested_sae_id')->nullable()->after('sae_id')->constrained('saes')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['requested_sae_id']);
            $table->dropColumn('requested_sae_id');
            
            $table->dropForeign(['sae_id']);
            $table->unsignedBigInteger('sae_id')->nullable(false)->change();
            $table->foreign('sae_id')->references('id')->on('saes')->cascadeOnDelete();
        });
    }
};
