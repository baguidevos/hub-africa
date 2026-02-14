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
        Schema::table('type_livrable_entrepreneurs', function (Blueprint $table) {
            $table->string('niveau_concerne')->nullable();
            $table->integer('note_max')->default(20);
            $table->integer('note_min_validation')->default(10);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('type_livrable_entrepreneurs', function (Blueprint $table) {
            $table->dropColumn(['note_max', 'note_min_validation', 'niveau_concerne']);
        });
    }
};
