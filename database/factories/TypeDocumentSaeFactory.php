<?php

namespace Database\Factories;

use App\Models\TypeDocumentSae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TypeDocumentSaeFactory extends Factory
{
    protected $model = TypeDocumentSae::class;

    public function definition(): array
    {
        return [
            'libelle' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
