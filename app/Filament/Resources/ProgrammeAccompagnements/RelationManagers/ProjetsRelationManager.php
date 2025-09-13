<?php

namespace App\Filament\Resources\ProgrammeAccompagnementResource\RelationManagers;

use App\Filament\Resources\Projets\Schemas\ProjetForm;
use App\Models\Projet;
use Filament\Actions\AssociateAction;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DetachAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjetsRelationManager extends RelationManager
{
    protected static string $relationship = 'projets';

    public function form(Schema $schema): Schema
    {
        return ProjetForm::configure($schema);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nom_du_projet')
            ->columns([
                TextColumn::make('entrepreneur.nom')
                    ->searchable()
                    ->sortable(),

                ImageColumn::make('logo'),

                ImageColumn::make('affiche'),

                TextColumn::make('odd'),
                TextColumn::make('etape_actuelle'),
                self::getTextColumnTableComponent('problematique'),
//                self::getTextColumnTableComponent('presentation_produit_service'),
//                self::getTextColumnTableComponent('segments_clients'),
//                self::getTextColumnTableComponent('proposition_valeur'),
//                self::getTextColumnTableComponent('resume_projet'),
//                self::getTextColumnTableComponent('pitch_projet'),
//                self::getTextColumnTableComponent('prochaines_etapes'),
//                self::getTextColumnTableComponent('ce_que_vous_avez_realise'),
//                self::getTextColumnTableComponent('blocages'),
                IconColumn::make('a_leve_des_fonds')
                ->boolean(),
                TextColumn::make('montant_levee_fonds'),
                TextColumn::make('montant_investi'),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->headerActions([
//                CreateAction::make(),
                AttachAction::make()
                    //TODO:Afficher l'email de l'entreprenur a côté
//                    ->schema(fn (AttachAction $action): array => [
//                        $action->getRecordSelect()
//                        ->live()
//                        ->afterStateUpdated( fn(Set $set, $state) => $set('projet.entrepreneur.email', Projet::firstWhere('nom_du_projet', $state)->entrepreneur->email)),
//                        TextEntry::make('projet.entrepreneur.email'),
//                    ])
                    ->preloadRecordSelect()
                    ->recordSelectSearchColumns(['nom_du_projet'])
                    ->multiple()
                    ->label('Accompagné un projet')
            ])
            ->recordActions([
                DetachAction::make()
                ->label('Retirer du programme')
                ->button()
                ->icon(Heroicon::ArrowLeft),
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
            ->modifyQueryUsing(fn(Builder $query) => $query->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]));
    }


    public static function getTextColumnTableComponent(string $column)
    {
        return TextColumn::make($column)
            ->formatStateUsing(fn($state) => Html::make($state));
    }
}
