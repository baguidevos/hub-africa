<?php

namespace App\Filament\Clusters\Blog\Resources\Tags\Pages;

use App\Actions\TagActions\CreatePostCategorieAction;
use App\Filament\Clusters\Blog\Resources\Tags\TagResource;
use App\Models\Tag;
use App\Services\AuthServices;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListTags extends ListRecords
{
    protected static string $resource = TagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->action(function ($data){
                CreatePostCategorieAction::create($data);
            }),
        ];
    }
}
