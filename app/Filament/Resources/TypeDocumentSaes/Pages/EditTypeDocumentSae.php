<?php

namespace App\Filament\Resources\TypeDocumentSaes\Pages;

use App\Filament\Resources\TypeDocumentSaes\TypeDocumentSaeResource;
use App\Services\AuthServices;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditTypeDocumentSae extends EditRecord
{
    protected static string $resource = TypeDocumentSaeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['sae_id'] = AuthServices::AuthUserSae()->id;
        return $data;
    }
}
