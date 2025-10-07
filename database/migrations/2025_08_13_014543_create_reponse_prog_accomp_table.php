<?php

use App\Models\Entrepreneur;
use App\Models\Formulaire;
use App\Models\ProgrammeAccompagnement;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reponse_prog_accomp', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(ProgrammeAccompagnement::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Entrepreneur::class)->constrained('entrepreneurs')->cascadeOnDelete();
            $table->json('reponses');
            $table->boolean('statut_validation')->default(false);
            $table->boolean('statut_archivage')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reponse_formulaires');
    }
};
