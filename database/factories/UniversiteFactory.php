<?php

namespace Database\Factories;

use App\Models\Universite;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class UniversiteFactory extends Factory
{
    protected $model = Universite::class;

    public function definition(): array
    {
        return [
            'nom' => $this->faker->word(),
            'logo' => $this->faker->word(),
            'email' => $this->faker->unique()->safeEmail(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
