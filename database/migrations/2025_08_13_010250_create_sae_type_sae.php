<?php

use App\Models\Sae;
use App\Models\TypeSae;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sae_type_sae', function (Blueprint $table) {
            $table->foreignIdFor(Sae::class)->constrained('saes')->cascadeOnDelete();
            $table->foreignIdFor(TypeSae::class)->constrained('type_saes')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sae_type_sae');
    }
};
