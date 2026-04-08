<?php

namespace App\Filament\Admin\Resources\Cours\Tables;

use App\Filament\Sae\Resources\CoursResource\CoursResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CoursTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->columns([
                TextColumn::make('nom_du_cours'),

                TextColumn::make('resume_du_cours')
                    ->label('Cours')
                    ->formatStateUsing(fn ($state) => str($state)->limit(10))
                    ->markdown(),

                ImageColumn::make('lien_video')
                    ->label('Aperçu Vidéo')
                    ->getStateUsing(fn ($record) => $record->getYoutubeThumbnailUrl())
                    ->url(fn ($record) => $record->lien_video)
                    ->openUrlInNewTab()
                    ->square(),

                IconColumn::make('est_public')
                    ->boolean(),

                TextColumn::make('etape_accompagnement')
                    ->label('Niveau'),
                TextColumn::make('ressources_count')
                    ->label('Nombre de ressource')
                    ->counts('ressources'),
            ])
            ->filters([
                //
            ])
            ->emptyStateHeading('Aucun cour à ce jour')
            ->emptyStateDescription('Veuillez créer un cour pour commencer !')
            ->emptyStateActions([
                Action::make('creer_cours')
                    ->label('Créer un cour')
                    ->url(CoursResource::getUrl('create', panel: filament()->getPanel('saes')->getId())),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
