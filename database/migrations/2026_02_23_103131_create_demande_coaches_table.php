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
        Schema::create('demande_coaches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('coach_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('entrepreneur_id')->constrained('entrepreneurs')->cascadeOnDelete();
            $table->foreignId('sae_id')->constrained('saes')->cascadeOnDelete();
            $table->foreignId('programme_accompagnement_id')->nullable()->constrained('programme_accompagnements')->nullOnDelete();
            $table->string('statut')->default(\App\Enums\StatutDemandeEnum::En_Attente->value);
            $table->text('message_coach')->nullable();
            $table->text('commentaire_responsable')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_coaches');
    }
};
