<?php

use App\Models\ProgrammeAccompagnement;
use App\Models\Projet;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projet_programme', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Projet::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(ProgrammeAccompagnement::class)->constrained()->cascadeOnDelete();
            $table->date('rejoint_le')->nullable();
            $table->date('sorti_le')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projet_programme');
    }
};
