<?php

use App\Models\Entrepreneur;
use App\Models\Projet;
use App\Models\Sae;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projet_sae', function (Blueprint $table) {
            $table->foreignIdFor(Sae::class)->constrained('saes')->cascadeOnDelete();
            $table->foreignIdFor(Projet::class)->constrained('projets')->cascadeOnDelete();
            $table->timestamps();


            $table->comment('La table qui sert a enrégistrer les projet accepté en demande par un sae');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projet_sae');
    }
};
