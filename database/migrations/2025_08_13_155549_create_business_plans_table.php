<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('business_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Projet::class)->constrained()->cascadeOnDelete();
            $table->string('num_enregistrement')->nullable();
            $table->date('date_debut_activite')->nullable();
            $table->year('annee_demarrage')->nullable();
            $table->decimal('ca_mensuel', 15, 0)->nullable();
            $table->decimal('ca_annuel', 15, 0)->nullable();
            $table->decimal('ca_annee_passee', 15, 0)->nullable();
            $table->decimal('ca_annuel_passe', 15, 0)->nullable();
            $table->decimal('depenses_mensuelles', 15, 0)->nullable();
            $table->decimal('benefices_net_moyen', 15, 0)->nullable();
            $table->longText('produits_services')->nullable();
            $table->longText('activites_cles')->nullable();
            $table->longText('besoin_ressources')->nullable();
            $table->longText('partenaires_cles')->nullable();
            $table->longText('structure_couts')->nullable();
            $table->longText('sources_revenus')->nullable();
            $table->longText('strategie_marketing')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_plans');
    }
};
