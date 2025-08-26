<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('formulaires', function (Blueprint $table) {
            $table->foreignIdFor(\App\Models\Sae::class)->nullable();
        });
    }
};
