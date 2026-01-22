<?php

namespace App\Filament\Partenaire\Resources\Projets\Tables;

use AlperenErsoy\FilamentExport\Actions\FilamentExportHeaderAction;
use App\Filament\Coachs\Resources\Projets\ProjetResource;
use App\Filament\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use App\Helper\NotificationHelper;
use App\Models\Projet;
use App\Models\TypeLivrableEntrepreneur;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\IconSize;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ProjetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                View::make('filament.partenaire.resources.projets.projet_card'),
                //                ProjetsRelationManager::getTextColumnTableComponent('blocages'),

            ])->contentGrid(['xs' => 1, 'md' => 2, 'lg' => 3])->extraAttributes(['class' => 'p-0'])
            ->filters([
                SelectFilter::make('saes')
                    ->relationship('saes', 'nom_sae')
                    ->preload()
                    ->searchable()
                    ->label('SAE'),
                // TrashedFilter::make(),
            ])
            ->emptyStateHeading('Aucun projet accepté')
            ->emptyStateDescription('Veuillez accepter un projet !')
            ->emptyStateActions([
                Action::make('acceptation')
                    ->label('Voir les demandes')
                    ->url(fn() => DemandeAccompagnementResource::getUrl()),
            ])
            ->emptyStateDescription('Veuillez accepter un projet pour le voir apparaître ici !')
            ->recordActionsAlignment('start')
            ->recordActions([
                Action::make('detail')
                    ->label('Voir le projet')
                    ->button()
                    ->icon(Heroicon::Eye)
                    ->url('/')
                    ->color(Color::Purple),
                Action::make('document')
                    ->label('Voir les documents')
                    ->url('/')
                    ->button()
                    ->icon(Heroicon::DocumentCheck)
                    ->color(Color::Blue)

            ])
            ->headerActions([
                FilamentExportHeaderAction::make('exporter')
                    ->outlined()
                    ->disabled()
                    ->label('Exporter les projets')
                    ->icon(Heroicon::ArrowDownTray)
                    ->color('success')
                    ->size('lg'),
            ]);
    }
}
