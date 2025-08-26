<?php

namespace Database\Factories;

use App\Models\Entrepreneur;
use App\Models\Projet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ProjetFactory extends Factory
{
    protected $model = Projet::class;

    public function definition(): array
    {
        return [
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'entrepreneur_id' => Entrepreneur::factory(),
        ];
    }
}
