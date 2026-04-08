<?php

namespace App\Filament\Admin\Clusters\Blog\Resources\Posts\Pages;

use App\Filament\Admin\Clusters\Blog\Resources\Posts\PostResource;
use App\Services\AuthServices;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $user = AuthServices::AuthUser();
        $data['user_id'] = $user->id;
        $data['sae_id'] = $user->sae->id;

        return $data;
    }
}
