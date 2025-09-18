<?php

use App\Enums\StatutDemandeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatutDemandeInDemandeAccompagnementsTable extends Migration
{
    public function up(): void
    {
        Schema::table('demande_accompagnements', function (Blueprint $table) {
            $table->string('statut_demande')->after('programme_accompagnement_id')->default(StatutDemandeEnum::En_Attente);
        });
    }
}
