<?php

namespace App\Actions\ActiviteActions;

use App\Models\Activite;
use App\Models\Tag;
use App\Services\AuthServices;

class CreateActiviteAction
{
    public static function create(array $data) : void
    {
        if(!isset($data['sae_id'])){
            $data['sae_id'] = AuthServices::AuthUserSae()->id;
        }

        Activite::create($data);
    }
}
