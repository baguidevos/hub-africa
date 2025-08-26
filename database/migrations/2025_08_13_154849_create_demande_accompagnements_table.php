<?php

use App\Models\Entrepreneur;
use App\Models\ProgrammeAccompagnement;
use App\Models\Sae;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('demande_accompagnements', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Entrepreneur::class)->constrained('entrepreneurs');
            $table->foreignIdFor(ProgrammeAccompagnement::class)->constrained('saes');
            $table->boolean('statut_acceptation')->default(false);
            $table->longText('commentaire')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demande_accompagnements');
    }
};
