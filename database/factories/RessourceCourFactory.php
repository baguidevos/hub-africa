<?php

namespace Database\Factories;

use App\Models\Cour;
use App\Models\RessourceCour;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class RessourceCourFactory extends Factory
{
    protected $model = RessourceCour::class;

    public function definition(): array
    {
        return [
            'chemin_de_la_ressource' => $this->faker->word(),
            'lien_drive_de_la_ressource' => $this->faker->word(),
            'type_de_la_ressource' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'cours_id' => Cour::factory(),
        ];
    }
}
