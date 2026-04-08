<?php

namespace App\Filament\Admin\Clusters\Blog\Resources\PostCategories\Pages;

use App\Actions\PostCategorieActions\CreatePostCategorieAction;
use App\Filament\Admin\Clusters\Blog\Resources\PostCategories\PostCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class ListPostCategories extends ListRecords
{
    protected static string $resource = PostCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->action(fn ($data) => CreatePostCategorieAction::create($data))
                ->schema([
                    Group::make([
                        TextInput::make('name')
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set('slug', str($get('name'))->slug()))
                            ->required(),
                        TextInput::make('slug')
                            ->readOnly()
                            ->required(),
                    ])->columns(2),
                    Textarea::make('description')
                        ->columnSpanFull(),
                ]),
        ];
    }
}
