<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjetUser extends Migration
{
    public function up(): void
    {
        Schema::create('projet_user', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained('users');
            $table->foreignIdFor(\App\Models\Projet::class)->constrained('projets');



            $table->comment('La table qui sert a enrégistrer les projet suivi par un coach');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projet_user');
    }
}
