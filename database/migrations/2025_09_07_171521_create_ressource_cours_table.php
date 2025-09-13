<?php

use App\Models\Cour;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRessourceCoursTable extends Migration
{
    public function up(): void
    {
        Schema::create('ressource_cours', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Cour::class)->constrained('cours')->cascadeOnDelete();
            $table->string('chemin_de_la_ressource')->nullable();
            $table->string('lien_drive_de_la_ressource')->nullable();
            $table->string('type_de_la_ressource')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ressource_cours');
    }
}
