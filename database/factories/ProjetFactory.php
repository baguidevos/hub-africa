<?php

namespace Database\Factories;

use App\Enums\NiveauAccompagnementEnum;
use App\Models\Entrepreneur;
use App\Models\ProgrammeAccompagnement;
use App\Models\Projet;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ProjetFactory extends Factory
{
    protected $model = Projet::class;

    public function definition(): array
    {
        return [
            'entrepreneur_id' => Entrepreneur::count() > 0 ? Entrepreneur::inRandomOrder()->first()->id : Entrepreneur::factory(),
            'logo' => $this->faker->imageUrl(),
            'affiche' => $this->faker->imageUrl(),
            'problematique' => $this->faker->paragraph,
            'presentation_produit_service' => $this->faker->paragraph,
            'segments_clients' => $this->faker->paragraph,
            'proposition_valeur' => $this->faker->paragraph,
            'domaine_projet' => $this->faker->word,
            'odd' => $this->faker->word,
            'resume_projet' => $this->faker->paragraph,
            'pitch_projet' => $this->faker->paragraph,
            'niveau_accompagnement' => NiveauAccompagnementEnum::Preincubation->value,
            'etape_actuelle' => $this->faker->word,
            'prochaines_etapes' => $this->faker->paragraph,
            'a_leve_des_fonds' => $this->faker->boolean,
            'montant_levee_fonds' => $this->faker->numberBetween(10000, 1000000),
            'montant_investi' => $this->faker->numberBetween(1000, 100000),
            'ce_que_vous_avez_realise' => $this->faker->paragraph,
            'blocages' => $this->faker->paragraph,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Projet $projet) {
            if (User::count() > 0) {
                $projet->users()->attach(User::inRandomOrder()->first());
            }
            if (ProgrammeAccompagnement::count() > 0) {
                $projet->programmeAccompagnements()->attach(ProgrammeAccompagnement::inRandomOrder()->first());
            }
        });
    }
}
