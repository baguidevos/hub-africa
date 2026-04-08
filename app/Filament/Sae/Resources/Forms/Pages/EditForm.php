<?php

namespace App\Filament\Sae\Resources\Forms\Pages;

use App\Filament\Sae\Resources\Forms\FormResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditForm extends EditRecord
{
    protected static string $resource = FormResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         DeleteAction::make(),
    //     ];
    // }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')
                ->label('Aperçu du formulaire')
                ->icon('heroicon-m-eye')
                ->url(fn () => FormResource::getUrl('view', ['record' => $this->getRecord()->uuid]))
                ->openUrlInNewTab(),

            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // dd($data);

        // S'assurer que les champs ont des IDs et un ordre
        if (isset($data['fields_definition'])) {
            foreach ($data['fields_definition'] as $index => &$field) {
                if (empty($field['id'])) {
                    $field['id'] = 'field_'.uniqid();
                }
                $field['order'] = $index;
            }
        }

        return $data;
    }
}
