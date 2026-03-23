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
        Schema::table('entrepreneurs', function (Blueprint $table) {
            // Dans certains environnements, la colonne est peut-être déjà présente mais non nullable
            // On s'assure qu'elle l'est et on ajuste la contrainte.
            
            // On ignore l'erreur si la contrainte n'existe pas encore
            try {
                $table->dropForeign(['sae_id']);
            } catch (\Exception $e) {
                // Pas de contrainte trouvée, on continue
            }

            $table->unsignedBigInteger('sae_id')->nullable()->change();
            
            // On remet la contrainte avec cascadeOnDelete ou nullOnDelete selon le besoin.
            // Le projet semble utiliser nullOnDelete pour SAE provenance.
            $table->foreign('sae_id')->references('id')->on('saes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entrepreneurs', function (Blueprint $table) {
            // On ne peut pas facilement remettre une contrainte non-nullable s'il y a des nulls
            // Mais pour la cohérence :
            $table->dropForeign(['sae_id']);
            $table->unsignedBigInteger('sae_id')->nullable(false)->change();
            $table->foreign('sae_id')->references('id')->on('saes')->onDelete('cascade');
        });
    }
};
