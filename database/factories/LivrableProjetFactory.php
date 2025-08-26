<?php

namespace Database\Factories;

use App\Models\Entrepreneur;
use App\Models\LivrableProjet;
use App\Models\Projet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class LivrableProjetFactory extends Factory
{
    protected $model = LivrableProjet::class;

    public function definition(): array
    {
        return [
            'titre_livrable' => $this->faker->word(),
            'chemin_livrable' => $this->faker->word(),
            'lien_drive' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'entrepreneur_id' => Entrepreneur::factory(),
            'projet_id' => Projet::factory(),
        ];
    }
}
