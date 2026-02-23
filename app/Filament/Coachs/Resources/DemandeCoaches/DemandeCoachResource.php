<?php

namespace App\Filament\Coachs\Resources\DemandeCoaches;

use App\Filament\Coachs\Resources\DemandeCoaches\Pages\ManageDemandeCoaches;
use App\Filament\Coachs\Resources\DemandeCoaches\Pages\ViewDemandeCoach;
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
use Filament\Forms\Components\MarkdownEditor;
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
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;
use App\Models\Sae;
use App\Models\Entrepreneur;
use App\Models\ProgrammeAccompagnement;
use App\Enums\StatutDemandeEnum;

class DemandeCoachResource extends Resource
{
    protected static ?string $model = DemandeCoach::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('sae_id')
                    ->label('Sae')
                    ->options(fn() => Auth::user()->toutesLesSaes()->pluck('nom_sae', 'id'))
                    ->required()
                    ->live(),
                Select::make('entrepreneur_id')
                    ->label('Entrepreneur')
                    ->options(function (callable $get) {
                        $saeId = $get('sae_id');
                        if (!$saeId) {
                            return [];
                        }

                        return Entrepreneur::whereHas('saes', function (Builder $query) use ($saeId) {
                            $query->where('saes.id', $saeId);
                        })->pluck('nom', 'id');
                    })
                    ->required()
                    ->searchable(),
                Select::make('programme_accompagnement_id')
                    ->label('Programme d’accompagnement')
                    ->options(function (callable $get) {
                        $saeId = $get('sae_id');
                        if (!$saeId) {
                            return [];
                        }

                        return ProgrammeAccompagnement::where('sae_id', $saeId)
                            ->where('etat_de_fermeture', false)
                            ->pluck('nom_du_programme', 'id');
                    })
                    ->searchable(),
                MarkdownEditor::make('message_coach')
                    ->label('Message / Raison de la demande')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Détails de la demande')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('sae.nom_sae')
                            ->label('SAE'),
                        TextEntry::make('entrepreneur.nom')
                            ->label('Entrepreneur'),
                        TextEntry::make('programmeAccompagnement.nom_du_programme')
                            ->label('Programme'),
                        TextEntry::make('statut')
                            ->badge(),
                        TextEntry::make('created_at')
                            ->label('Date de soumission')
                            ->dateTime(),
                    ]),
                Section::make('Votre message')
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
                TextColumn::make('entrepreneur.nom')
                    ->label('Entrepreneur')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('sae.nom_sae')
                    ->label('SAE')
                    ->sortable(),
                TextColumn::make('statut')
                    ->badge()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Date demande')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
                ForceDeleteAction::make(),
                RestoreAction::make(),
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
        return parent::getEloquentQuery()->where('coach_id', Auth::id());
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
