<?php

namespace App\Filament\Resources\Forms\Pages;

use App\Filament\Resources\Forms\FormResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class CreateForm extends CreateRecord
{
    protected static string $resource = FormResource::class;

    //    protected string $view = "filament.resources.form-resource.pages.create-form";

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = Auth::user()->load('sae');
        $data['sae_id'] = $user->sae->id;
        $data['user_id'] = $user->id;

        // dd($data);

        // S'assurer que les champs ont des IDs uniques
        // if (isset($data['fields_definition'])) {
        //     foreach ($data['fields_definition'] as $index => &$field) {
        //         if (empty($field['id'])) {
        //             $field['id'] = 'field_' . uniqid();
        //         }
        //         $field['order'] = $index;
        //     }
        // }

        return $data;
    }

    //    public function content(Schema $schema): Schema
    //    {
    //        return $schema->view('filament.resources.form-resource.pages.create-form') ;
    //    }
}
