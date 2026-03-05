<?php

namespace App\Filament\Entrepreneur\Resources\LivrableProjets;

use App\Filament\Entrepreneur\Resources\LivrableProjets\Pages\CreateLivrableProjet;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Pages\EditLivrableProjet;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Pages\ListLivrableProjets;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Pages\ViewLivrableProjet;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Schemas\LivrableProjetForm;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Schemas\LivrableProjetInfolist;
use App\Filament\Entrepreneur\Resources\LivrableProjets\Tables\LivrableProjetsTable;
use App\Filament\Traits\AuthTrait\AccessEntrepreneurResourceTrait;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Helper\NotificationHelper;
use App\Models\Projet;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconSize;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class LivrableProjetResource extends Resource
{
    use AccessEntrepreneurResourceTrait;

    protected static ?string $model = \App\Models\LivrableProjet::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::Folder;
    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::FolderOpen;
    protected static string | UnitEnum | null $navigationGroup = 'Projet';


    protected static ?string $navigationLabel = "Livrables";

     protected ?string $heading = "Livrables du projet";

    protected static ?string $recordTitleAttribute = 'titre_livrable';

    // public static function canAccess(): bool
    // {
    //     return !Auth::guard('entrepreneur')->guest();
    // }

    public static function form(Schema $schema): Schema
    {
        return LivrableProjetForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LivrableProjetInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LivrableProjetsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLivrableProjets::route('/'),
//            'create' => CreateLivrableProjet::route('/create'),
            'view' => ViewLivrableProjet::route('/{record}'),
            'edit' => EditLivrableProjet::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }


    public static function joinFileAction()
    {
        return Action::make('jointure')
            ->icon(Heroicon::Link)
            ->label('Joindre un livrable')
            ->button()
            ->color('warning')
            ->schema(
                fn(Schema $schema) => LivrableProjetForm::configure($schema)
            )->action(function (array $data, Action $action) {

                // dd($data);  

                if (isset($data['chemin_livrable'])) {
                    $dernier_element = explode('/', $data['chemin_livrable']);

                    /**
                     * @var Projet
                     * */
                    Auth::guard('entrepreneur')->user()->projet->livrables()->create([
                        'titre_livrable' => $data['titre_livrable'],
                        'chemin_livrable' => $data['chemin_livrable'],
                        'lien_drive' => $data['lien_drive'],
                        'type_livrable_entrepreneur_id' => $data['type_livrable_entrepreneur_id'],
                        'text_du_lien' => end($dernier_element)
                    ]);
                    // dd($data, $record, );

                    NotificationHelper::displayNotification(
                        'Soumission livrable',
                        "Le livrable a été soumis avec succès",
                        Heroicon::CheckCircle,
                        'success'
                    )->iconSize(IconSize::TwoExtraLarge);
                }

                if(!isset($data['chemin_livrable']))
                {

                    // le content du modal lors de l'erreur (bug)
                    $action->modalContent(Html::make("Erreur"));

                    // Notif pour erreur
                    Notification::make('erreur_fichier_manquant')
                        ->title('Fichier manquant')
                        ->body("Votre fichier manque, rechoisir le fichier")
                        ->icon(Heroicon::ExclamationTriangle)
                        ->iconColor("danger")
                        ->iconSize(IconSize::ExtraLarge)
                        ->color('danger')
                        ->send();

                    //Arrêt sans fermer le modal
                    throw new Halt();
                }

            });
    }
}
