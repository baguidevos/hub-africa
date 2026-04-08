<?php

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
        Schema::table('demande_accompagnements', function (Blueprint $table) {
            if (! Schema::hasColumn('demande_accompagnements', 'commentaire')) {
                $table->longText('commentaire')->after('date_demande')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('demande_accompagnements', function (Blueprint $table) {
            if (Schema::hasColumn('demande_accompagnements', 'commentaire')) {
                $table->dropColumn('commentaire');
            }
            //
        });
    }
};
