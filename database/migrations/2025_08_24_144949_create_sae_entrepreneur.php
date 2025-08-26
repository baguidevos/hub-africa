<?php

use App\Models\Entrepreneur;
use App\Models\Sae;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sae_entrepreneur', function (Blueprint $table) {
            $table->foreignIdFor(Sae::class)->constrained('saes');
            $table->foreignIdFor(Entrepreneur::class)->constrained('entrepreneurs');
            $table->date('rejoint_le')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sae_entrepreneur');
    }
};
