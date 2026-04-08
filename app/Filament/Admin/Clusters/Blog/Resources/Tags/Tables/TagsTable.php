<?php

namespace App\Filament\Admin\Clusters\Blog\Resources\Tags\Tables;

use App\Actions\PostCategorieActions\UpdatePostCategorieAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TagsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->columns([
                TextColumn::make('libelle'),
                TextColumn::make('posts_count')
                    ->counts('posts')
                    ->label('Nombre de posts')
                    ->badge(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->action(fn ($data, $record) => UpdatePostCategorieAction::update($data, $record)),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
