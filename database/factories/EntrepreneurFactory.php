<?php

namespace Database\Factories;

use App\Models\Entrepreneur;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class EntrepreneurFactory extends Factory
{
    protected $model = Entrepreneur::class;

    public function definition(): array
    {
        return [
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'user_id' => User::factory(),
        ];
    }
}
