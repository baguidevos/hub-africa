<?php

namespace App\Actions\PostCategorieActions;

use App\Models\PostCategory;
use App\Models\Tag;
use App\Services\AuthServices;

class UpdatePostCategorieAction
{
    public static function update(array $data, PostCategory $postCategory) : void
    {
        $user = AuthServices::AuthUser();
        if(!isset($data['sae_id'])){
            $data['sae_id'] = $user->sae->id;
        }

        $postCategory->update($data);
    }
}
