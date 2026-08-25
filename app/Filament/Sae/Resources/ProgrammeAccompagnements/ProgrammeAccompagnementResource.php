<?php

namespace App\Filament\Sae\Resources\ProgrammeAccompagnements;

use App\Filament\Sae\Resources\Forms\FormResource;
use App\Filament\Sae\Resources\ProgrammeAccompagnements\RelationManagers\ProjetsRelationManager;
use App\Helper\NotificationHelper;
use App\Models\ProgrammeAccompagnement;
use BackedEnum;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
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
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;

class ProgrammeAccompagnementResource extends Resource
{
    protected static ?string $model = ProgrammeAccompagnement::class;

    protected static ?string $slug = 'programme_accompagnements';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::AcademicCap;

    protected static string|\UnitEnum|null $navigationGroup = 'Appels a candidature';

    protected static ?string $navigationLabel = "Programme d'accompagnements";

    #[Computed(persist: true, cache: true)]
    public function getResponsibles()
    {
        return Auth::user();
    }

    public static function canAccess(): bool
    {
        return ! Auth::guest();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                    ->columnSpanFull()
                    ->components([
                        TextInput::make('nom_du_programme')
                            ->label('Nom du programme')
                            ->required(),
                        Select::make('form_id')
                            ->label('Formulaire')
                            // ->readOnly()
                            ->native(false)
                            ->required()
                            ->belowContent(Auth::user()?->sae?->formulaires ? '' : Action::make('formulaire')
                                ->label('Créer un formulaire')
                                ->url(FormResource::getUrl('create'), shouldOpenInNewTab: true)
                                ->icon(Heroicon::ClipboardDocument)
                                ->button()
                            )
                            ->options(function () {
                                $sae = Auth::user()?->sae;

                                if (! $sae) {
                                    NotificationHelper::displayNotification(
                                        title: 'Aucune SAE associée',
                                        message: 'Vous n’êtes associé à aucune SAE. Veuillez vérifier votre compte.',
                                        icon: Heroicon::ExclamationTriangle,
                                        color: 'danger'
                                    );

                                    return [];
                                }

                                $formulaires = $sae->formulaires()
                                    ->actifsOuverts()
                                    ->pluck('title', 'id')
                                    ->toArray();

                                if (empty($formulaires)) {
                                    NotificationHelper::displayNotification(
                                        title: 'Manque de formulaire',
                                        message: 'Vous ne possédez aucun formulaire actif. Veuillez en créer un !',
                                        icon: Heroicon::ExclamationTriangle,
                                        color: 'danger'
                                    );
                                }

                                return $formulaires;
                            })
                            ->searchable()
                            ->placeholder('Choisissez un formulaire')
                            ->required()
                            ->default(function () {
                                $sae = Auth::user()?->sae;

                                if (! $sae) {
                                    return null;
                                }

                                // 🔹 Récupère le premier formulaire actif et ouvert comme valeur par défaut
                                $firstFormulaire = $sae->formulaires()
                                    ->actifsOuverts()
                                    ->first();
                                // dd($firstFormulaire);

                                return $firstFormulaire?->id;
                            }),
                        MarkdownEditor::make('description_du_programme')
                            ->label('Description du programme')
                            ->columnSpanFull(),
                    ]),

                DatePicker::make('debut_inscription')
                    ->label('Date de début des inscriptions au programme')
                    ->required()
                    ->minDate(Carbon::now())
                    ->validationMessages([
                        'required' => 'Veuillez renseigner cette date.',
                        'minDate' => 'La date doit être supérieure ou égale à la date actuelle.',

                    ])
                    ->native(false),
                DatePicker::make('fin_inscription')
                    ->label('Date de fin des inscriptions au programme')
                    ->required()
                    ->minDate(Carbon::now()->addDay())
                    ->validationMessages([
                        'required' => 'Veuillez renseigner cette date.',
                        'minDate' => 'La date doit être supérieure ou égale à la date actuelle.',

                    ])
                    ->maxDate(Carbon::now()->addYear())
                    ->native(false),

                DatePicker::make('date_debut')
                    ->required()
                    ->minDate(Carbon::now())
                    ->maxDate(Carbon::now()->addYear())
                    ->label('Date de debut du programme')
                    ->native(false),

                DatePicker::make('date_fin')
                    ->label('Date de fin du programme')
                    ->required()
                    ->minDate(Carbon::now()->addDay())
                    ->maxDate(Carbon::now()->addYear())
                    ->native(false),

                Hidden::make('sae_id')
                    ->required()
                    ->default(fn () => Auth::user()->sae?->id),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sae.nom_sae'),
                TextColumn::make('form.title')
                    ->label('Nom du formulaire'),
                TextColumn::make('nom_du_programme'),
                TextColumn::make('projets_count')
                    ->counts('projets')
                    ->badge()
                    ->label('Nombre de projets'),

                TextColumn::make('fin_inscription')
                    ->date(),

                TextColumn::make('debut_inscription')
                    ->date(),

                TextColumn::make('date_fin')
                    ->date(),

                TextColumn::make('date_debut')
                    ->date(),

                TextColumn::make('etat_de_fermeture')
                    ->label('Etat de fermeture')
                    ->formatStateUsing(fn ($state) => $state == false ? 'Ouvert' : 'Fermé')
                    ->badge()
                    ->color(fn ($state) => $state == false ? 'success' : 'danger'),

            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->emptyStateHeading('Aucun programme d\'accompagnement à ce jour')
            ->emptyStateDescription('Veuillez lancer un programme !')
            ->emptyStateActions([
                CreateAction::make()
                    ->label('Lancer un programme')
                    ->slideOver()
                    ->icon('heroicon-o-plus')
                    ->color('primary'),
            ])
            ->recordActions([
                Action::make('FermetureAction')
                    ->label(fn ($record) => $record->etat_de_fermeture ? 'Rouvrir le programme' : 'Fermer le programme')
                    ->action(function ($record) {
                        //                        ds($record->etat_de_fermeture, );
                        $record->etat_de_fermeture ? $record->update(['etat_de_fermeture' => false]) : $record->update(['etat_de_fermeture' => true]);
                        //                         $record->save();
                    })
                    ->color(fn ($record) => $record->etat_de_fermeture ? 'success' : 'danger')
                    ->button(),
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                    RestoreAction::make(),
                    ForceDeleteAction::make(),
                ]),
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
            // FormulairesRelationManager::class,
            ProjetsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Sae\Resources\ProgrammeAccompagnements\Pages\ListProgrammeAccompagnements::route('/'),
            // 'create' => \App\Filament\Sae\Resources\ProgrammeAccompagnements\Pages\CreateProgrammeAccompagnement::route('/create'),
            'edit' => \App\Filament\Sae\Resources\ProgrammeAccompagnements\Pages\EditProgrammeAccompagnement::route('/{record}/edit'),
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
