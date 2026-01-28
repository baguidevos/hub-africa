<?php

namespace App\Filament\Coachs\Resources\Projets\Pages;

use App\Filament\Coachs\Resources\Projets\ProjetResource;
use App\Models\LivrableProjet;
use App\Models\Projet;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconSize;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class DataGroupDetailProjet extends \Filament\Resources\Pages\Page implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithSchemas;
    use InteractsWithTable;

    protected static string $resource = ProjetResource::class;

    public Projet $projet;

    protected string $view = 'livewire.projet.datagroupdetailprojet';

    public function mount(Projet $record): void
    {
        //        dd($record->livrables);
        $this->projet = $record;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => $this->projet->livrables()->getQuery())
            ->columns([
                Stack::make([
                    ImageColumn::make('image')
                        ->getStateUsing(
                            function ($record): string {
                                $fileExtension = pathinfo(storage_path('app/private/' . $record->chemin_livrable), PATHINFO_EXTENSION);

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
                ])
                    ->alignCenter()
                    ->alignment(Alignment::Center),
                //                ->extraAttributes(['class' => "items-center-safe justify-center text-center"])
            ])
            ->contentGrid([
                'md' => 4,
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->emptyStateHeading('Aucun document de projet à ce jour')
            ->emptyStateDescription("Veuillez soumettre un document ou demander à l'entrepreneur d'en soumettre !")
            ->recordActionsAlignment('center')
            ->recordActions([
                //
                Action::make('telecharger_livrable')
                    ->label('Télécharger')
                    ->hiddenLabel()
                    ->link()
                    ->button()
                    ->icon(Heroicon::ArrowDownTray)
                    ->extraAttributes(['download' => true])
                    ->url(fn($record) => Storage::disk('public')->download($record->chemin_livrable)),
                //                Action::make('telecharger_livrable')
                //                    ->label('Voir')
                //                    ->link()
                //                    ->url(fn($record) => Storage::temporaryUrl($record->chemin_livrable, 3600)),
                DeleteAction::make()
                    ->hiddenLabel()
                    ->button()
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
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
