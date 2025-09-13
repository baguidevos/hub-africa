<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSaeProvenanceIdColumnToEntrepreneursTable extends Migration
{
    public function up(): void
    {
        Schema::table('entrepreneurs', function (Blueprint $table) {
            $table->foreignIdFor(\App\Models\Sae::class)->after('id');
        });
    }
}
