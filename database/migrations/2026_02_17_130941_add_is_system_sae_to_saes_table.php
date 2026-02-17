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
        Schema::table('saes', function (Blueprint $table) {
            $table->boolean('est_system_sae')->default(false)->after('est_officiel');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('saes', function (Blueprint $table) {
            $table->dropColumn('est_system_sae');
        });
    }
};
