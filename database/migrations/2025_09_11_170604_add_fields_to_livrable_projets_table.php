<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToLivrableProjetsTable extends Migration
{
    public function up(): void
    {
        Schema::table('livrable_projets', function (Blueprint $table) {
            $table->foreignIdFor(\App\Models\TypeLivrableEntrepreneur::class)->constrained();
        });
    }
}
