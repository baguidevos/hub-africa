<?php

use App\Enums\StatutAccompagnementActifEnum;
use App\Enums\StatutDemandeEnum;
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
        Schema::create('accompagnement_actifs', function (Blueprint $table) {
             $table->id();
             $table->foreignId('sae_id')->constrained('saes')->cascadeOnDelete();
             $table->foreignId('entrepreneur_id')->constrained('entrepreneurs')->cascadeOnDelete();
            $table->foreignId('programme_accompagnement_id')->constrained('programme_accompagnements')->cascadeOnDelete();
            $table->timestamp('date_debut');
            $table->timestamp('date_fin_prevue')->nullable();
            $table->timestamp('date_fin_reelle')->nullable();
            $table->string('statut')->default(StatutAccompagnementActifEnum::En_Cours);
            // , ['en_cours', 'termine', 'abandonne','annule']
            $table->timestamps();

            // Index pour les requêtes fréquentes
            $table->index(['entrepreneur_id', 'statut']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accompagnement_actifs');
    }
};
