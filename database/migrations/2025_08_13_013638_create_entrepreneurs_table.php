<?php

use App\Models\Sae;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('entrepreneurs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Sae::class)->nullable()->constrained('saes')->nullOnDelete(); // Provenance, le met a nul quand le sae est supprimé
            $table->string('nom');
            $table->string('prenom');
            $table->string('email');
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('genre');
            $table->string('telephone')->nullable();
            $table->string('profession');
            $table->string('nationalite');
            $table->string('adresse');
            $table->string('pays_residence');

            $table->string('statut_professionnel')->nullable();
            $table->string('niveau_etude')->nullable();
            $table->string('domaine_etude')->nullable();
            $table->text('passions')->nullable();
            $table->longText('realisations_personnelles')->nullable();
            $table->longText('motivation_projet')->nullable();
            $table->text('plus_grande_faiblesse')->nullable();

            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entrepreneurs');
    }
};
