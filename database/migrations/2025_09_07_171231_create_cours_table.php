<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCoursTable extends Migration
{
    public function up(): void
    {
        Schema::create('cours', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Sae::class)->constrained()->cascadeOnDelete();
            $table->string('nom_du_cours');
            $table->longText('resume_du_cours');
            $table->boolean('est_public');
            $table->string('etape_accompagnement');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cours');
    }
}
