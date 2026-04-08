<?php

namespace App\Actions\TagActions;

use App\Models\Tag;
use App\Services\AuthServices;

class UpdateTagAction
{
    public static function update(array $data, Tag $tag): void
    {
        $user = AuthServices::AuthUser();
        if (! isset($data['sae_id'])) {
            $data['sae_id'] = $user->sae->id;
        }
        if (! isset($data['user_id'])) {
            $data['user_id'] = $user->id;
        }

        $tag->update($data);
    }
}
