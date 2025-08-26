<?php

use App\Models\ProgrammeAccompagnement;
use App\Models\Projet;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projet_prog_accomp', function (Blueprint $table) {
            $table->foreignIdFor(Projet::class)->constrained();
            $table->foreignIdFor(ProgrammeAccompagnement::class)->constrained();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projet_prog_accomp');
    }
};
