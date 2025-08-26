<?php

namespace Database\Factories;

use App\Models\Sae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class SaeFactory extends Factory
{
    protected $model = Sae::class;

    public function definition(): array
    {
        return [
            'nom_sae' => $this->faker->word(),
            'email' => $this->faker->unique()->safeEmail(),
            'logo' => $this->faker->word(),
            'vision' => $this->faker->word(),
            'mission' => $this->faker->word(),
            'objectifs' => $this->faker->word(),
            'services' => $this->faker->word(),
            'description' => $this->faker->text(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
