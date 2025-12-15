<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('form_responses', function (Blueprint $table) {
            $table->foreignId('demande_accompagnement_id')
                ->nullable()
                ->after('entrepreneur_id')
                ->constrained('demande_accompagnements')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('form_responses', function (Blueprint $table) {
            $table->dropForeign(['demande_accompagnement_id']);
            $table->dropColumn('demande_accompagnement_id');
        });
    }
};
