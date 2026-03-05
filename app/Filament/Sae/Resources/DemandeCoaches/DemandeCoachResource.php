<?php

namespace App\Filament\Sae\Resources\DemandeCoaches;

use App\Filament\Sae\Resources\DemandeCoaches\Pages\ManageDemandeCoaches;
use App\Filament\Sae\Resources\DemandeCoaches\Pages\ViewDemandeCoach;
use App\Models\DemandeCoach;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Filament\Infolists\Components\TextEntry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;
use App\Enums\StatutDemandeEnum;
use App\Models\AccompagnementActif;
use App\Enums\StatutAccompagnementActifEnum;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\DemandeCoachMailable;
use UnitEnum;

class DemandeCoachResource extends Resource
{
    protected static ?string $model = DemandeCoach::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBoxArrowDown;

    protected static string | UnitEnum | null $navigationGroup = 'Appels a candidature';
    protected static ?int $navigationSort = 35;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('coach_name')
                    ->label('Coach')
                    ->formatStateUsing(fn($record) => $record?->coach?->getFilamentName())
                    ->disabled(),
                TextInput::make('entrepreneur_name')
                    ->label('Entrepreneur')
                    ->formatStateUsing(fn($record) => $record?->entrepreneur?->getFilamentName())
                    ->disabled(),
                Textarea::make('message_coach')
                    ->label('Message du coach')
                    ->disabled()
                    ->columnSpanFull(),
                Select::make('statut')
                    ->label('Décision')
                    ->options(StatutDemandeEnum::class)
                    ->required()
                    ->live(),
                Textarea::make('commentaire_responsable')
                    ->label('Commentaire du responsable')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Demande')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('coach.prenom')
                            ->label('Coach')
                            ->formatStateUsing(fn($record) => $record->coach->getFilamentName()),
                        TextEntry::make('entrepreneur.nom')
                            ->label('Entrepreneur')
                            ->formatStateUsing(fn($record) => $record->entrepreneur->getFilamentName()),
                        TextEntry::make('sae.nom_sae')
                            ->label('SAE'),
                        TextEntry::make('programmeAccompagnement.nom_du_programme')
                            ->label('Programme'),
                        TextEntry::make('statut')
                            ->badge(),
                        TextEntry::make('created_at')
                            ->label('Soumis le')
                            ->dateTime(),
                    ]),
                Section::make('Message du coach')
                    ->schema([
                        TextEntry::make('message_coach')
                            ->label('')
                            ->markdown()
                            ->columnSpanFull(),
                    ]),
                Section::make('Réponse du responsable')
                    ->hidden(fn($record) => blank($record->commentaire_responsable))
                    ->schema([
                        TextEntry::make('commentaire_responsable')
                            ->label('')
                            ->markdown()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('coach.prenom')
                    ->label('Coach')
                    ->formatStateUsing(fn($record) => $record->coach->getFilamentName())
                    ->searchable()
                    ->sortable(),
                TextColumn::make('entrepreneur.nom')
                    ->label('Entrepreneur')
                    ->formatStateUsing(fn($record) => $record->entrepreneur->getFilamentName())
                    ->searchable()
                    ->sortable(),
                TextColumn::make('statut')
                    ->badge()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                // TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                ...ManageDemandeCoaches::getTableRecordActions()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $saeId = Auth::user()->sae_id;
        return parent::getEloquentQuery()->where('sae_id', $saeId);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageDemandeCoaches::route('/'),
            'view' => ViewDemandeCoach::route('/{record}'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
