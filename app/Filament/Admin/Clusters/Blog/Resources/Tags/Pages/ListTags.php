<?php

namespace App\Filament\Admin\Clusters\Blog\Resources\Tags\Pages;

use App\Filament\Admin\Clusters\Blog\Resources\Tags\TagResource;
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
                    \App\Actions\PostCategorieActions\CreatePostCategorieAction::create($data);
                }),
        ];
    }
}
