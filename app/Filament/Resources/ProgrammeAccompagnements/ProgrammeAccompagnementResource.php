<?php

namespace App\Filament\Resources\ProgrammeAccompagnements;

use App\Filament\Resources\ProgrammeAccompagnementResource\Pages;
use App\Filament\Resources\ProgrammeAccompagnementResource\RelationManagers\FormulairesRelationManager;
use App\Filament\Resources\ProgrammeAccompagnementResource\RelationManagers\ProjetsRelationManager;
use App\Models\ProgrammeAccompagnement;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProgrammeAccompagnementResource extends Resource
{
    protected static ?string $model = ProgrammeAccompagnement::class;

    protected static ?string $slug = 'programme_accompagnements';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
//                TextEntry::make('updated_at')
//                    ->label('Last Modified Date')
//                    ->state(fn(?ProgrammeAccompagnement $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
//
//                TextEntry::make('created_at')
//                    ->label('Created Date')
//                    ->state(fn(?ProgrammeAccompagnement $record): string => $record?->created_at?->diffForHumans() ?? '-'),

                Grid::make(1)
                    ->columnSpanFull()
                    ->components([
                        TextInput::make('nom_du_programme')
                            ->label('Nom du programme')
                            ->required(),
                        MarkdownEditor::make('description_du_programme')
                            ->label('Description du programme')
                    ]),

                DatePicker::make('debut_inscription')
                    ->label('Date de début des inscriptions au programme')
                    ->required()
                    ->native(false),
                DatePicker::make('fin_inscription')
                    ->label('Date de fin des inscriptions au programme')
                    ->required()
                    ->native(false),

                DatePicker::make('date_debut')
                    ->required()
                    ->label('Date de debut du programme')
                    ->native(false),

                DatePicker::make('date_fin')
                    ->label('Date de fin du programme')
                    ->required()
                    ->native(false),


                Hidden::make('formulaire_id')
                    ->default(fn() => \Auth::user()->sae->formulaire->id),

                Hidden::make('sae_id')
                    ->required()
                    ->default(fn() => \Auth::user()->sae->id),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('fin_inscription')
                    ->date(),

                TextColumn::make('debut_inscription')
                    ->date(),

                TextColumn::make('date_fin')
                    ->date(),

                TextColumn::make('date_debut')
                    ->date(),

                TextColumn::make('formulaire.titre_formulaire'),

                TextColumn::make('sae.nom_sae'),
            ])
            ->filters([
                TrashedFilter::make(),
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
            ]);
    }

    public static function getRelations(): array
    {
        return [
            FormulairesRelationManager::class,
            ProjetsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProgrammeAccompagnements::route('/'),
            'create' => Pages\CreateProgrammeAccompagnement::route('/create'),
            'edit' => Pages\EditProgrammeAccompagnement::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return [];
    }
}
