<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sae_user', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Sae::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(\App\Models\User::class)->constrained()->cascadeOnDelete();
            $table->string('role')->nullable(); // coach, assistant, etc.
            $table->datetime('date_debut')->default(now());
            $table->datetime('date_fin')->nullable(); // Pour les affectations temporaires
            $table->boolean('is_active')->default(true); // pour les affectations temporaires et desactivation

            // Empêcher qu'un user soit affecté 2x à la même SAE secondaire
            $table->unique(['user_id', 'sae_id'], 'user_sae_unique');

            $table->comment('Table des affectations des utilisateurs aux SAE secondaires. Pour les coachs et responsable qui appartiennent à une SAE secondaire.');

            // Index pour les performances
            // $table->index(['user_id', 'is_active']);
            // $table->index(['sae_id', 'is_active']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_sae');
    }
};
