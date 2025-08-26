<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('programme_accompagnements', function (Blueprint $table) {
            $table->string('nom_du_programme')->nullable()->after('id');
            $table->string('description_du_programme')->nullable()->after('nom_du_programme');
        });
    }
};
