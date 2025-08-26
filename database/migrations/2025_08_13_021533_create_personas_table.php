<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\User::class)->constrained('users');
            $table->foreignIdFor(\App\Models\Sae::class)->constrained('saes')->cascadeOnDelete();
            $table->foreignIdFor(\App\Models\TypePersona::class)->constrained('type_personas');
            $table->string('nom');
            $table->string('prenom');
            $table->string('telephone')->nullable();
            $table->string('genre');
            $table->string('profession');
            $table->string('nationalite');
            $table->string('adresse');
            $table->string('pays_residence');
            $table->boolean('statut_approbation')->default(false);
            $table->boolean('conditions_utilisation')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
