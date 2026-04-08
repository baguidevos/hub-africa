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
        Schema::table('livrable_projets', function (Blueprint $table) {
            $table->string('statut')->default('en_attente');
            $table->text('commentaire_evaluation')->nullable();
            $table->integer('note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('livrable_projets', function (Blueprint $table) {
            $table->dropColumn(['statut', 'commentaire_evaluation', 'note']);
        });
    }
};
