<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsInProjetProgAccompTable extends Migration
{
    public function up(): void
    {
        Schema::table('projet_prog_accomp', function (Blueprint $table) {
//            $table->id();
            $table->date('rejoint_le')->nullable();
            $table->date('sorti_le')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::table('projet_prog_accomp', function (Blueprint $table) {
            //
        });
    }
}
