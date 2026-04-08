<?php

namespace App\Filament\Admin\Clusters\Blog\Resources\Posts\Pages;

use App\Filament\Admin\Clusters\Blog\Resources\Posts\PostResource;
use App\Services\AuthServices;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = AuthServices::AuthUser();
        $data['user_id'] = $user->id;
        $data['sae_id'] = $user->sae->id;

        return $data;
    }
}
