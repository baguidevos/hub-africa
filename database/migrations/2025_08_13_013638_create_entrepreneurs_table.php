<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('entrepreneurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email');
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('genre');
            $table->string('telephone')->nullable();
            $table->string('profession');
            $table->string('nationalite');
            $table->string('adresse');
            $table->string('pays_residence');

            $table->string('statut_professionnel')->nullable();//e
            $table->string('niveau_etude')->nullable();//e
            $table->string('domaine_etude')->nullable();//e
            $table->text('passions')->nullable();//e
            $table->longText('realisations_personnelles')->nullable();//e
            $table->longText('motivation_projet')->nullable();//e
            $table->text('plus_grande_faiblesse')->nullable();//e
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entrepreneurs');
    }
};
