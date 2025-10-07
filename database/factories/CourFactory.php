<?php

namespace Database\Factories;

use App\Models\Cour;
use App\Models\Sae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class CourFactory extends Factory
{
    protected $model = Cour::class;

    public function definition(): array
    {
        return [
            'sae_id' => Sae::factory(),
            'nom_du_cours' => $this->faker->sentence(3),
            'resume_du_cours' => $this->faker->randomHtml(10, 4),
            'est_public' => $this->faker->boolean(),
            'etape_accompagnement' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
