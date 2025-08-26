<?php

use App\Models\Formulaire;
use App\Models\Sae;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('programme_accompagnements', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Sae::class)->constrained('saes')->cascadeOnDelete();
            $table->foreignIdFor(Formulaire::class)->constrained();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->date('debut_inscription')->nullable();
            $table->date('fin_inscription')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programme_accompagnements');
    }
};
