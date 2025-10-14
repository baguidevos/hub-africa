<?php

namespace App\Actions\PostCategorieActions;

use App\Models\PostCategory;
use App\Models\Tag;
use App\Services\AuthServices;

class CreatePostCategorieAction
{
    public static function create(array $data) : void
    {
        $user = AuthServices::AuthUser();
        if(!isset($data['sae_id'])){
            $data['sae_id'] = $user->sae->id;
        }

        PostCategory::create($data);
    }
}
