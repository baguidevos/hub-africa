<?php

namespace Database\Factories;

use App\Models\Form;
use App\Models\FormResponse;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class FormResponseFactory extends Factory
{
    protected $model = FormResponse::class;

    public function definition(): array
    {
        return [
            'uuid' => Str::uuid(),
            'form_id' => Form::factory(),
            'responses_data' => [
                'field_1' => fake()->sentence(),
                'field_2' => fake()->email(),
                'field_3' => fake()->paragraph(),
            ],
            'metadata' => [
                'browser' => fake()->randomElement(['Chrome', 'Firefox', 'Safari', 'Edge']),
                'platform' => fake()->randomElement(['Windows', 'Mac', 'Linux', 'iOS', 'Android']),
                'screen_resolution' => fake()->randomElement(['1920x1080', '1366x768', '2560x1440']),
            ],
            'respondent_email' => fake()->safeEmail(),
            'respondent_name' => fake()->name(),
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'completion_time' => fake()->numberBetween(60, 900), // 1 à 15 minutes en secondes
            'is_complete' => true,
            'submitted_at' => fake()->dateTimeBetween('-60 days', 'now'),
        ];
    }

    public function incomplete(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_complete' => false,
            'submitted_at' => null,
        ]);
    }
}
