<?php

use App\Models\Entrepreneur;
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
        Schema::create('form_responses', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->index();
            $table->foreignIdFor(Entrepreneur::class)->constrained()->cascadeOnDelete();
            $table->foreignId('form_id')->constrained('forms')->onDelete('cascade');


            // ✅ STOCKAGE JSON - Toutes les réponses
            $table->json('responses_data')->comment('Toutes les réponses en JSON');
            $table->json('metadata')->nullable()->comment('Métadonnées de soumission');

            // Informations du répondant
            $table->string('respondent_email')->nullable()->index();
            $table->string('respondent_name')->nullable();

            // Tracking
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->integer('completion_time')->nullable()->comment('Temps en secondes');
            $table->boolean('is_complete')->default(true);

            // Timestamps
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();

            // Index d'optimisation
            $table->index(['form_id', 'submitted_at'], 'idx_form_submitted');
            $table->index('respondent_email', 'idx_respondent_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_responses');
    }
};
