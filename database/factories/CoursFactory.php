<?php

namespace Database\Factories;

use App\Models\Cour;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class CoursFactory extends Factory
{
    protected $model = Cour::class;

    public function definition(): array
    {
        return [
            'nom_du_cours' => $this->faker->word(),
            'resume_du_cours' => $this->faker->word(),
            'ressources_du_cours' => $this->faker->words(),
            'est_public' => $this->faker->boolean(),
            'etape_accompagnement' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
