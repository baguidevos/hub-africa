<?php

use App\Models\DemandeAccompagnement;
use App\Models\Entrepreneur;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notations', function (Blueprint $table) {
            $table->id();
            // $table->foreignIdFor(Entrepreneur::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(DemandeAccompagnement::class)->constrained()->cascadeOnDelete();
            $table->tinyInteger('score');
            $table->longText('feedback')->nullable();
            $table->longText('observations')->nullable();
            $table->longText('actions_correctives')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notations');
    }
};
