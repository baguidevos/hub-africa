<?php

use App\Models\Form;
use App\Models\Sae;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programme_accompagnements', function (Blueprint $table) {
            $table->id();
            $table->string('nom_du_programme')->nullable();
            $table->string('description_du_programme')->nullable();
            $table->foreignIdFor(Sae::class)->constrained('saes')->cascadeOnDelete();
            $table->foreignIdFor(Form::class)->constrained()->cascadeOnDelete();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->date('debut_inscription')->nullable();
            $table->date('fin_inscription')->nullable();
            $table->boolean('etat_de_fermeture')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programme_accompagnements');
    }
};
