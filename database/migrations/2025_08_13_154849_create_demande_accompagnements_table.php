<?php

use App\Enums\StatutDemandeEnum;
use App\Models\Entrepreneur;
use App\Models\ProgrammeAccompagnement;
use App\Models\Sae;
use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demande_accompagnements', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Sae::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Entrepreneur::class)->constrained('entrepreneurs')->cascadeOnDelete();

            // CORRECTION: La contrainte pointe maintenant vers la bonne table.
            $table->foreignIdFor(ProgrammeAccompagnement::class)->constrained('programme_accompagnements')->cascadeOnDelete();
            $table->string('statut_demande')->default(StatutDemandeEnum::En_Attente->value);
            $table->date('date_demande')->default(Carbon::now());
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demande_accompagnements');
    }
};
