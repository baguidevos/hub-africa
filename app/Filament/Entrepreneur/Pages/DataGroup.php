<?php

namespace App\Filament\Entrepreneur\Pages;

use App\Filament\Coachs\Resources\Projets\ProjetResource;
use App\Filament\Entrepreneur\Resources\LivrableProjets\LivrableProjetResource;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Schemas\LivrableProjetForm;
use App\Helper\NotificationHelper;
use App\Models\LivrableProjet;
use App\Models\Projet;
use App\Models\TypeLivrableEntrepreneur;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Image;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\IconSize;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use UnitEnum;

class DataGroup extends Page implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;

    protected static string $resource = ProjetResource::class;
    protected static string | UnitEnum | null $navigationGroup = 'Projet';
    public Projet $projet;
    protected string $view = 'livewire.projet.datagroupdetailprojet';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::Folder;
    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::FolderOpen;

    public static function canAccess(): bool
    {
        return false;
    }

    public function mount(): void
    {
//        dd($record);
        $this->projet = Auth::guard('entrepreneur')->user()->projet;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => $this->projet->livrables()->getQuery())
            ->columns([
                Stack::make([
                    ImageColumn::make('image')->state(asset('images/icon/word.jpeg'))->alignCenter()->imageSize(100),
                    TextColumn::make('titre_livrable')
                        ->weight(FontWeight::ExtraBold)
                        ->alignCenter()
                ])
                    ->alignCenter()
                    ->alignment(Alignment::Center)
//                ->extraAttributes(['class' => "items-center-safe justify-center text-center"])
            ])
            ->contentGrid([
                'md' => 4
            ])
            ->filters([
                //
            ])
            ->headerActions([
                LivrableProjetResource::joinFileAction()

            ])
            ->recordActionsAlignment('center')
            ->recordActions([
                //
                Action::make('telecharger_livrable')
                    ->label('Télécharger')
                    ->link()
                    ->icon(Heroicon::ArrowDownTray)
                    ->extraAttributes(['download' => true])
                    ->url(fn($record) => Storage::temporaryUrl($record->chemin_livrable, 3600)),
//                Action::make('telecharger_livrable')
//                    ->label('Voir')
//                    ->link()
//                    ->url(fn($record) => Storage::temporaryUrl($record->chemin_livrable, 3600)),
                DeleteAction::make()
                    ->action(function (LivrableProjet $record) {
                        Storage::disk('local')->delete($record->chemin_livrable);

                        $record->delete();

                        Notification::make('sup_livrable')
                            ->title("Suppression du livrable")
                            ->body("Livrable supprimé avec succès")
                            ->icon(Heroicon::CheckCircle)
                            ->iconColor("success")
                            ->iconSize(IconSize::TwoExtraLarge)
                            ->color("success")
                            ->send();
                    })
            ])
            ->toolbarActions([

                BulkActionGroup::make([
                    //
                ]),
            ]);
    }

}
