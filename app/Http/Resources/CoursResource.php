<?php

namespace App\Http\Resources;

use App\Models\Cour;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Cour */
class CoursResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom_du_cours' => $this->nom_du_cours,
            'resume_du_cours' => $this->resume_du_cours,
            'ressources_du_cours' => $this->ressources_du_cours,
            'est_public' => $this->est_public,
            'etape_accompagnement' => $this->etape_accompagnement,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
