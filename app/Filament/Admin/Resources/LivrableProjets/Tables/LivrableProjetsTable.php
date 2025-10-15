<?php

namespace App\Filament\Admin\Resources\LivrableProjets\Tables;

use App\Filament\Admin\Resources\Projets\ProjetResource;
use App\Filament\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\IconSize;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class LivrableProjetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->deferLoading()
            ->columns([
                Stack::make([
//                   Grid::make(2)->extraAttributes(['class' => 'gap-0'])
//                    ->schema([
                    IconColumn::make('nom_du_projet')
                        ->url(fn($record) =>
                        ProjetResource::getUrl('livrables',
                            ['record' => $record],
                            panel: filament()->getPanel('admin')->getId()))
                        ->icon(Heroicon::Folder)
                        ->size(IconSize::TwoExtraLarge)->alignCenter(),
                    TextColumn::make('nom_du_projet')
                        ->url(fn($record) =>
                        ProjetResource::getUrl('livrables',
                            ['record' => $record],
                            panel: filament()->getPanel('admin')->getId()))
                        ->alignCenter(),
//                    ])
                ])->alignCenter()
            ])
            ->emptyStateHeading('Aucun projet à ce jour')
            ->emptyStateDescription("Il faut des inscrits !")
            ->recordActionsAlignment('center')
            ->contentGrid(['xs' => 2, 'md' => 4, 'lg' => 6])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
//                BulkActionGroup::make([
//                    DeleteBulkAction::make(),
//                    ForceDeleteBulkAction::make(),
//                    RestoreBulkAction::make(),
//                ]),
            ]);
    }
}
