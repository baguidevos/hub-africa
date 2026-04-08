<?php

namespace App\Filament\Entrepreneur\Resources\LivrableProjets\Tables;

use App\Filament\Entrepreneur\Resources\LivrableProjets\LivrableProjetResource;
use App\Models\LivrableProjet;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconSize;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class LivrableProjetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Stack::make([
                    ImageColumn::make('image')
                        ->getStateUsing(
                            function ($record): string {
                                $fileExtension = pathinfo(storage_path('app/private/'.$record->chemin_livrable), PATHINFO_EXTENSION);

                                if ($fileExtension == 'docx') {
                                    return asset('images/icon/doc.png');
                                }
                                if ($fileExtension == 'pdf') {
                                    return asset('images/icon/pdf1.png');
                                }
                                if ($fileExtension == 'xls') {
                                    return asset('images/icon/xls.png');
                                }

                                return asset('images/icon/default.png');
                            }
                        )->alignCenter()->imageSize(100),
                    TextColumn::make('titre_livrable')
                        ->weight(FontWeight::ExtraBold)
                        ->alignCenter(),
                    TextColumn::make('statut')
                        ->badge()
                        ->alignCenter(),
                    TextColumn::make('note')
                        ->formatStateUsing(fn ($state) => $state !== null ? "Note : {$state}" : '')
                        ->color(fn ($state) => $state >= 12 ? 'success' : 'danger')
                        ->badge()
                        ->alignCenter(),
                ])
                    ->alignCenter()
                    ->alignment(Alignment::Center),
            ])
            ->recordActionsAlignment('center')
            ->contentGrid([
                'md' => 4,
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->emptyStateHeading('Aucun livrable à ce jour')
            ->emptyStateDescription('Veuillez uploader vos livrables !')
            ->emptyStateActions([
                LivrableProjetResource::joinFileAction(),
            ])
            ->recordActions([
                Action::make('telecharger_livrable')
                    ->label('Télécharger')
                    ->hiddenLabel()
                    ->link()
                    ->button()
                    ->color('warning')
                    ->tooltip('Télécharger')
                    ->icon(Heroicon::ArrowDownTray)
                    ->extraAttributes(['download' => true])
                    ->action(fn ($record) => Storage::disk('public')->download($record->chemin_livrable)),
                DeleteAction::make()
                    ->hidden(fn () => Filament::getCurrentPanel()?->getId() === 'partenaire')
                    ->hiddenLabel()
                    ->button()
                    ->tooltip('Supprimer')
                    ->action(function (LivrableProjet $record) {
                        Storage::disk('local')->delete($record->chemin_livrable);

                        $record->delete();

                        Notification::make('sup_livrable')
                            ->title('Suppression du livrable')
                            ->body('Livrable supprimé avec succès')
                            ->icon(Heroicon::CheckCircle)
                            ->iconColor('success')
                            ->iconSize(IconSize::TwoExtraLarge)
                            ->color('success')
                            ->send();
                    }),
                ViewAction::make()
                    ->hidden(fn () => Filament::getCurrentPanel()?->getId() === 'partenaire')
                    ->hiddenLabel()
                    ->button()
                    ->tooltip('Voir'),
                EditAction::make()
                    ->hidden(fn () => Filament::getCurrentPanel()?->getId() === 'partenaire')
                    ->hiddenLabel()
                    ->button()
                    ->tooltip('Modifier'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //                    DeleteBulkAction::make(),
                    //                    ForceDeleteBulkAction::make(),
                    //                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
