<?php

namespace App\Actions\ActiviteActions;

use App\Models\Activite;
use App\Models\Tag;
use App\Services\AuthServices;

class UpdateActiviteAction
{
    public static function update(array $data, Activite $activite) : void
    {
        if(!isset($data['sae_id'])){
            $data['sae_id'] = AuthServices::AuthUserSae()->id;
        }

        $activite->update($data);
    }
}
