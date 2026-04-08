<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saes', function (Blueprint $table) {
            $table->id();
            $table->string('nom_sae');
            $table->string('nom_universite')->nullable()->default('Aucune');
            $table->string('email_sae');
            $table->string('logo');
            $table->text('vision');
            $table->text('mission');
            $table->text('objectifs');
            $table->longText('services');
            $table->longText('description');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saes');
    }
};
