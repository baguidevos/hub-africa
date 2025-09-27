<?php

namespace App\Filament\Clusters\Blog\Resources\Posts\Schemas;

use App\Enums\PostStatusEnum;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                RichEditor::make('content')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('thumbnail'),
                Select::make('status')
                ->options(PostStatusEnum::class)
                ->native(false)
                    ->required()
                    ->default(PostStatusEnum::DRAFT),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->native(false)
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('post_category_id')
                ->relationship('category', 'name')
                ->native(false)
                ->searchable()
                ->preload()
                    ->required(),
            ]);
    }
}
