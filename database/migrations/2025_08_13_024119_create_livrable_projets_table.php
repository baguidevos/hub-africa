<?php

use App\Models\Projet;
use App\Models\TypeLivrableEntrepreneur;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livrable_projets', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Projet::class)->constrained('projets')->cascadeOnDelete();
            $table->foreignIdFor(TypeLivrableEntrepreneur::class)->constrained('type_livrable_entrepreneurs')->cascadeOnDelete();
            $table->string('titre_livrable');
            $table->string('chemin_livrable');
            $table->string('text_du_lien')->nullable();
            $table->longText('lien_drive')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livrable_projets');
    }
};
