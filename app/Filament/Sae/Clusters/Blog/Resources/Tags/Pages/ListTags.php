<?php

namespace App\Filament\Sae\Clusters\Blog\Resources\Tags\Pages;

use App\Actions\TagActions\CreatePostCategorieAction;
use App\Filament\Sae\Clusters\Blog\Resources\Tags\TagResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTags extends ListRecords
{
    protected static string $resource = TagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->action(function ($data) {
                    CreatePostCategorieAction::create($data);
                }),
        ];
    }
}
