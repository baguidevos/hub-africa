<?php

use App\Models\Entrepreneur;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projets', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Entrepreneur::class)->constrained('entrepreneurs');

            $table->text('logo')->nullable();//projet
            $table->text('affiche')->nullable();//p


            $table->text('problematique')->nullable();//p
            $table->longText('presentation_produit_service')->nullable();//p
            $table->longText('segments_clients')->nullable();//p
            $table->longText('proposition_valeur')->nullable();//p
            $table->string('domaine_projet')->nullable();//p
            $table->string('odd')->nullable();//p
            $table->longText('resume_projet')->nullable();//p
            $table->longText('pitch_projet')->nullable();//p
            $table->string('etape_actuelle')->nullable();//p

            //Je vais faire une autre migration pout la levée de fonds
            $table->longText('prochaines_etapes')->nullable(); // p
            $table->boolean('a_leve_des_fonds')->default(false);
            $table->decimal('montant_levee_fonds', places: 0)->default(0);
            $table->decimal('montant_investi', places: 0)->nullable();
            $table->longText('ce_que_vous_avez_realise')->nullable();//p
            $table->longText('blocages')->nullable(); //p

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projets');
    }
};
