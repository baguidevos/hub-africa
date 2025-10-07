<?php

namespace Database\Factories;

use App\Models\Opportunite;
use App\Models\Sae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class OpportuniteFactory extends Factory
{
    protected $model = Opportunite::class;

    public function definition(): array
    {
        return [
            'contenu' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'sae_id' => Sae::factory(),
        ];
    }
}
