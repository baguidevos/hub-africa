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
        Schema::table('entrepreneurs', function (Blueprint $table) {
            $table->unsignedBigInteger('requested_sae_id')->nullable()->after('sae_id');
            $table->boolean('statut_approbation')->default(false)->after('requested_sae_id');

            $table->foreign('requested_sae_id')->references('id')->on('saes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entrepreneurs', function (Blueprint $table) {
            $table->dropForeign(['requested_sae_id']);
            $table->dropColumn(['requested_sae_id', 'statut_approbation']);
        });
    }
};
