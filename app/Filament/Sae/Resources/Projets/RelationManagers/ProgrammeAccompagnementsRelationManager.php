<?php

namespace App\Filament\Sae\Resources\Projets\RelationManagers;

use App\Models\ProgrammeAccompagnement;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProgrammeAccompagnementsRelationManager extends RelationManager
{
    protected static string $relationship = 'programmeAccompagnements';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('sae_id')
                    ->required()
                    ->integer(),

                TextInput::make('formulaire_id')
                    ->required()
                    ->integer(),

                DatePicker::make('date_debut'),

                DatePicker::make('date_fin'),

                DatePicker::make('debut_inscription'),

                DatePicker::make('fin_inscription'),

                TextEntry::make('created_at')
                    ->label('Created Date')
                    ->state(fn (?ProgrammeAccompagnement $record): string => $record?->created_at?->diffForHumans() ?? '-'),

                TextEntry::make('updated_at')
                    ->label('Last Modified Date')
                    ->state(fn (?ProgrammeAccompagnement $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('sae_id'),

                TextColumn::make('formulaire_id'),

                TextColumn::make('date_debut')
                    ->date(),

                TextColumn::make('date_fin')
                    ->date(),

                TextColumn::make('debut_inscription')
                    ->date(),

                TextColumn::make('fin_inscription')
                    ->date(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]));
    }
}
