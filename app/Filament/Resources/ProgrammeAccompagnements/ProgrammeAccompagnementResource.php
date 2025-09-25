<?php

namespace App\Filament\Resources\ProgrammeAccompagnements;

use App\Filament\Pages\FormulairePage;
use App\Filament\Resources\Formulaires\FormulaireResource;
use App\Filament\Resources\ProgrammeAccompagnementResource\Pages;
use App\Filament\Resources\ProgrammeAccompagnementResource\RelationManagers\FormulairesRelationManager;
use App\Filament\Resources\ProgrammeAccompagnementResource\RelationManagers\ProjetsRelationManager;
use App\Helper\NotificationHelper;
use App\Models\ProgrammeAccompagnement;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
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
use Filament\Tables\Columns\CheckboxColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class ProgrammeAccompagnementResource extends Resource
{
    protected static ?string $model = ProgrammeAccompagnement::class;

    protected static ?string $slug = 'programme_accompagnements';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::AcademicCap;

    protected static string|\UnitEnum|null $navigationGroup = 'Appels a candidature';

    protected static ?string $navigationLabel = "Programme d'accompagnements";


    public static function canAccess(): bool
    {
        return !Auth::guest();
    }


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

                Grid::make(2)
                    ->columnSpanFull()
                    ->components([
                        TextInput::make('nom_du_programme')
                            ->label('Nom du programme')
                            ->required(),
                        TextInput::make('formulaire_id')
                            ->readOnly()
                            ->required()
                            ->belowContent(Auth::user()->sae->formulaire ? "" :Action::make('formulaire')
                                ->label("Créer un formulaire")
                                ->url(FormulairePage::getUrl())
                                ->icon(Heroicon::ClipboardDocument)
                                ->button()
                            )
                            ->default(function() {

                                if (Auth::user()->sae->formulaire) {
                                    return Auth::user()->sae->formulaire->id;
                                } else {
                                    NotificationHelper::displayNotification(
                                        title: 'Manque de formulaire',
                                        message: 'Vous ne possedez pas de formulaire, Veuillez en créer un !',
                                        icon: Heroicon::ExclamationTriangle,
                                        color: 'danger');
                                    return null;
                                }
                            }),
                        MarkdownEditor::make('description_du_programme')
                            ->label('Description du programme')
                        ->columnSpanFull()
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

                Hidden::make('sae_id')
                    ->required()
                    ->default(fn() => Auth::user()->sae?->id),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sae.nom_sae'),
                TextColumn::make('formulaire.titre_formulaire'),
                TextColumn::make('nom_du_programme'),

                TextColumn::make('fin_inscription')
                    ->date(),

                TextColumn::make('debut_inscription')
                    ->date(),

                TextColumn::make('date_fin')
                    ->date(),

                TextColumn::make('date_debut')
                    ->date(),

                IconColumn::make('etat_de_fermeture')
                    ->label('Etat de fermeture')
                    ->boolean(),


            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('FermetureAction')
                    ->label(fn($record) => $record->etat_de_fermeture ? 'Fermer le programme' : 'Rouvrir le programme')
                    ->action(function ($record) {
//                        ds($record->etat_de_fermeture, );
                        $record->etat_de_fermeture ? $record->update(['etat_de_fermeture' => false]) : $record->update(['etat_de_fermeture' => true]);
//                         $record->save();
                    })
                    ->color(fn($record) => $record->etat_de_fermeture ? 'danger' : 'success')
                    ->button(),
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                    RestoreAction::make(),
                    ForceDeleteAction::make(),
                ])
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
            ->where('sae_id', Auth::user()->sae_id)
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return [];
    }
}
