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
        Schema::table('users', function (Blueprint $table) {
            //
            //
            if (! Schema::hasColumn('users', 'indicatif')) {
                $table->string('indicatif')->after('telephone')->default('+228');
            }
        });

        Schema::table('entrepreneurs', function (Blueprint $table) {
            //
            if (! Schema::hasColumn('entrepreneurs', 'indicatif')) {
                $table->string('indicatif')->after('telephone')->default('+228');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //

        });

        Schema::table('entrepreneurs', function (Blueprint $table) {
            //

        });
    }
};
