<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFeedbackColumnInDemandeAccompagnementsTable extends Migration
{
    public function up(): void
    {
        Schema::table('demande_accompagnements', function (Blueprint $table) {
            $table->longText('feedback')->after('commentaire')->nullable();
        });
    }
}
