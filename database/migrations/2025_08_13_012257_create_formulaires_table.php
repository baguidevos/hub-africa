<?php

use App\Models\ProgrammeAccompagnement;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('formulaires', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Sae::class);
            $table->string('titre_formulaire');
            $table->string('description')->nullable();
            $table->string('image')->nullable();
            $table->json('fichiers')->nullable();
            $table->boolean('statut_archivage')->default(false);
            $table->json('corps');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formulaires');
    }
};
