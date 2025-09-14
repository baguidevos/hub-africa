<?php

namespace Database\Factories;

use App\Models\TypeSae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TypeSaeFactory extends Factory
{
    protected $model = TypeSae::class;

    public function definition(): array
    {
        return [
            'libelle' => $this->faker->jobTitle(),
            'description' => $this->faker->text(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
