<?php

namespace App\Filament\Entrepreneur\Resources\Cours\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CoursTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Stack::make([
                    ImageColumn::make('lien_video')
                        ->label('Aperçu Vidéo')
                        ->getStateUsing(fn($record) => $record->getYoutubeThumbnailUrl())
                        ->extraAttributes(['class' => 'mb-2'])
                        ->extraImgAttributes(['class' => 'rounded-md'])
                        ->url(fn($record) => $record->lien_video)
                        ->openUrlInNewTab()
                        ->square()
                        ->imageSize(170)
                        ->alignCenter(),
                    TextColumn::make('nom_du_cours')
                        ->weight(FontWeight::ExtraBold)
                        ->alignCenter()
                        ->searchable(),

                    Grid::make()
                        ->schema([
                            TextColumn::make('niveau')
                                ->getStateUsing(fn() => "Niveau :"),
                            TextColumn::make('etape_accompagnement')
                        ])->grow(false)
                        ->extraAttributes(['class' => 'gap-0'])
                ])
                    ->alignCenter()
                    ->alignment(Alignment::Center)
            ])
            ->emptyStateHeading('Aucun cour disponible')
            ->emptyStateDescription('Vous êtes inscrits a aucun cours pour l\'instant !')
            // ->emptyStateActions([
            //     Action::make('')
            // ])
            ->recordActionsAlignment('end')
            ->contentGrid([
                'md' => 4,
                'xs' => 1
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->button()
                    ->color('info')
                    ->tooltip('Suivre le cour')
                    ->hiddenLabel(),
                //                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
