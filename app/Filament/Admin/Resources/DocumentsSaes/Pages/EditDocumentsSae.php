<?php

namespace App\Filament\Admin\Resources\DocumentsSaes\Pages;

use App\Filament\Admin\Resources\DocumentsSaes\DocumentsSaeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditDocumentsSae extends EditRecord
{
    protected static string $resource = DocumentsSaeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
