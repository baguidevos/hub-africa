<?php

namespace App\Http\Resources;

use App\Models\RessourceCour;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin RessourceCour */
class RessourceCourResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'chemin_de_la_ressource' => $this->chemin_de_la_ressource,
            'lien_drive_de_la_ressource' => $this->lien_drive_de_la_ressource,
            'type_de_la_ressource' => $this->type_de_la_ressource,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'cours_id' => $this->cours_id,

            'cours' => new CoursResource($this->whenLoaded('cours')),
        ];
    }
}
