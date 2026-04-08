<?php

namespace App\Filament\Sae\Resources\DocumentSaes\Pages;

use App\Filament\Sae\Resources\DocumentSaes\DocumentsSaeResource;
use App\Models\DocumentsSae;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ListDocumentsSaes extends ListRecords
{
    protected static string $resource = DocumentsSaeResource::class;

    protected ?string $heading = 'Vos documents';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->action(function (array $data): Model {
                    $data['sae_id'] = Auth::user()->sae_id;
                    $data['user_id'] = Auth::user()->id;
                    $data['lien_drive'] = $data['lien_drive'] ?? 'N/D';

                    return DocumentsSae::create($data);
                }),
        ];
    }
}
