<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projets', function (Blueprint $table) {
            $table->string('nom_du_projet')->after('id')->nullable();
        });
    }
};
