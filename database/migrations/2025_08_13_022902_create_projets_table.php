<?php

use App\Models\Entrepreneur;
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
        Schema::create('projets', function (Blueprint $table) {
            $table->id();

            // Colonne de 'add_extrafield_column_to_projets_table.php'
            $table->string('nom_du_projet')->nullable();

            $table->foreignIdFor(Entrepreneur::class)->constrained('entrepreneurs')->cascadeOnDelete();

            $table->text('logo')->nullable();
            $table->text('affiche')->nullable();

            $table->text('problematique')->nullable();
            $table->longText('presentation_produit_service')->nullable();
            $table->longText('segments_clients')->nullable();
            $table->longText('proposition_valeur')->nullable();
            $table->string('domaine_projet')->nullable();
            $table->string('odd')->nullable();
            $table->longText('resume_projet')->nullable();
            $table->longText('pitch_projet')->nullable();
            $table->string('etape_actuelle')->nullable();

            // Colonne de 'add_niveau_accompagnement_column_in_projets_table.php'
            $table->string('niveau_accompagnement')->nullable();

            $table->longText('prochaines_etapes')->nullable();
            $table->boolean('a_leve_des_fonds')->default(false);
            $table->decimal('montant_levee_fonds', 15, 2)->default(0); // Précision standardisée
            $table->decimal('montant_investi', 15, 2)->nullable(); // Précision standardisée
            $table->longText('ce_que_vous_avez_realise')->nullable();
            $table->longText('blocages')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projets');
    }
};
