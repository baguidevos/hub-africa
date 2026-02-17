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
        Schema::table('saes', function (Blueprint $table) {
            $table->string('email_sae')->nullable()->change();
            $table->string('logo')->nullable()->change();
            $table->text('vision')->nullable()->change();
            $table->text('mission')->nullable()->change();
            $table->text('objectifs')->nullable()->change();
            $table->longText('services')->nullable()->change();
            $table->longText('description')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('saes', function (Blueprint $table) {
            $table->string('email_sae')->nullable(false)->change();
            $table->string('logo')->nullable(false)->change();
            $table->text('vision')->nullable(false)->change();
            $table->text('mission')->nullable(false)->change();
            $table->text('objectifs')->nullable(false)->change();
            $table->longText('services')->nullable(false)->change();
            $table->longText('description')->nullable(false)->change();
        });
    }
};
