<?php

use App\Models\Sae;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTypeLivrableEntrepreneursTable extends Migration
{
    public function up(): void
    {
        Schema::create('type_livrable_entrepreneurs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Sae::class)->constrained('saes')->cascadeOnDelete();
            $table->string('libelle');
            $table->boolean('est_obligatoire');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('type_livrable_entrepreneurs');
    }
}
