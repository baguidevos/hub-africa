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
        Schema::create('partenaires', function (Blueprint $table) {
            $table->id();

            // Informations de base
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();

            // Informations professionnelles
            $table->string('entreprise')->nullable();
            $table->string('poste')->nullable();
            $table->string('telephone')->nullable();
            $table->string('site_web')->nullable();

            // Informations de partenariat
            $table->string('type_partenaire')->nullable(); // ex: investisseur, incubateur, mentor, etc.
            $table->string('secteur_activite')->nullable();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();

            // Adresse
            $table->string('adresse')->nullable();
            $table->string('ville')->nullable();
            $table->string('pays')->nullable();
            $table->string('code_postal')->nullable();

            // Statut
            $table->boolean('is_active')->default(true);
            $table->boolean('is_verified')->default(false);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partenaires');
    }
};
