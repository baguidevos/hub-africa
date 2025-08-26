<?php

namespace Database\Factories;

use App\Models\DocumentsSae;
use App\Models\TypeDocumentSae;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class DocumentsSaeFactory extends Factory
{
    protected $model = DocumentsSae::class;

    public function definition(): array
    {
        return [
            'titre_document' => $this->faker->word(),
            'chemin_document' => $this->faker->word(),
            'lien_drive' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'type_document_sae_id' => TypeDocumentSae::factory(),
        ];
    }
}
