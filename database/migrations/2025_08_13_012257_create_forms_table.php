<?php

use App\Models\Sae;
use App\Models\User;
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
            Schema::create('forms', function (Blueprint $table) {
                $table->id();
                $table->foreignIdFor(Sae::class)->constrained()->cascadeOnDelete();
                $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
                $table->uuid('uuid')->unique()->index();
                $table->string('title');
                $table->text('description')->nullable();

                // Pour le stockage des fichiers et images du formulaire
                $table->text('image')->nullable();
                $table->json('fichiers')->nullable();

                // ✅ STOCKAGE JSON - Tous les champs du formulaire
                $table->json('corps_formulaire')->nullable()->comment('Définition de tous les champs en JSON');

                // ✅ Configuration avancée en JSON
                $table->json('settings')->nullable()->comment('Paramètres du formulaire');
                $table->json('theme')->nullable()->comment('Personnalisation visuelle');

                // Paramètres de base
                $table->boolean('is_active')->default(true);
                $table->boolean('allow_multiple_responses')->default(true);
                $table->boolean('collect_email')->default(false);
                $table->boolean('require_login')->default(false);
                $table->datetime('closes_at')->nullable();

                // Relations
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->timestamps();

                // Index d'optimisation
                $table->index(['user_id', 'is_active'], 'idx_user_active');
                $table->index('created_at', 'idx_created_at');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forms');
    }
};
