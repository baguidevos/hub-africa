<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSaeIdInActivitesTable extends Migration
{
    public function up(): void
    {
        Schema::table('activites', function (Blueprint $table) {
            if (!Schema::hasColumn('activites', 'sae_id')) {

            $table->foreignIdFor(\App\Models\Sae::class)->after('id')->constrained()->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('activites', function (Blueprint $table) {
        });
    }
}
