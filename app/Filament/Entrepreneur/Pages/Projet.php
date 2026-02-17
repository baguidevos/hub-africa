<?php

namespace App\Filament\Entrepreneur\Pages;

use App\Filament\Admin\Resources\Projets\Schemas\ProjetForm;
use App\Filament\Sae\Resources\Projets\Schemas\ProjetInfolist;
use App\Filament\Traits\AuthTrait\AccessEntrepreneurResourceTrait;
use App\Models\Entrepreneur;
use App\Models\Projet as ModelsProjet;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use UnitEnum;


class Projet extends Page
{
    use AccessEntrepreneurResourceTrait;

    protected string $view = 'filament.entrepreneur.pages.pojet';

    //    protected static ?string $navigationLabel = 'Projet';
    protected static string|UnitEnum|null $navigationGroup = 'Projet';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Briefcase;

    public ?ModelsProjet $projet = null;

    public ?Entrepreneur $entrepreneur = null;

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    protected function getHeaderActions(): array
    {

        return [
            Action::make('aff_projet')
                ->label('Afficher le projet')
                //            ->url(route('entrepreneur.projet-record.view',['record' => $this->getRecord()->id ?? 'null'] )
                ->slideOver()
                ->modalHeading("Demande d'accompagnement de {$this->projet?->nom_du_proje}")
                ->modalSubmitAction(false)
                ->modalFooterActions([])
                ->modalCancelAction(false)
                //            ->modalContent()
                ->schema(fn(Schema $schema) => ProjetInfolist::configure($schema)->record($this->projet)),
            // ->button()

        ];
    }

    public function mount(): void
    {
        $this->projet = $this->getRecord();
        $this->form->fill($this->projet?->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                ProjetForm::getTitleAndFilesSection($this->getAfficheAndLogoFieldForEntrepreneurPanel()),
                ProjetForm::getProjectDetailSection(),
                ProjetForm::getFinanceSection(),
                $this->getFormActions()
            ])
            ->record($this->projet)
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $data['entrepreneur_id'] = Auth::guard('entrepreneur')->user()->id;

        $record = $this->projet;

        if (!$record) {
            $record = new ModelsProjet;
        }

        $record->fill($data);
        $record->save();

        if ($record->wasRecentlyCreated) {
            $this->form->record($record)->saveRelationships();
        }

        Notification::make()
            ->success()
            ->title('Saved')
            ->send();
    }


    protected function getFormActions()
    {
        return
            Action::make('save')
                ->label('Enrégistrer')
                ->icon(Heroicon::OutlinedDocumentCheck)
                ->submit('save');
    }

    public function getRecord(): ?ModelsProjet
    {
        $this->entrepreneur = Auth::guard('entrepreneur')->user();

        return ModelsProjet::query()
            ->where('entrepreneur_id', $this->entrepreneur->id)
            ->first();
    }

    public static function getCustumTextEntry(string $field)
    {
        return TextEntry::make($field)->inlineLabel()
            ->extraAttributes(['class' => 'block w-full max-w-none rounded-lg bg-gray-50 px-3 py-3 text-gray-800 shadow-sm ring-1 ring-gray-950/10 dark:prose-invert dark:bg-transparent dark:text-gray-400 dark:ring-white/10 sm:text-sm [&>ol]:list-decimal  [&>ul]:list-disc [&>ol>li]:pl-8 [&>ul>li]:pl-8'])
            ->extraEntryWrapperAttributes(['class' => "prose block w-full max-w-none rounded-lg bg-gray-50 px-3 py-3 text-gray-500 shadow-sm ring-1 ring-gray-950/10 dark:prose-invert dark:bg-transparent dark:text-gray-400 dark:ring-white/10 sm:text-sm"])
            ->formatStateUsing(fn(string $state): HtmlString => new HtmlString($state))
            ->columnSpanFull();
    }

    public function getAfficheAndLogoFieldForEntrepreneurPanel()
    {
        $sae_name = auth()->guard('entrepreneur')->user()->sae?->nom_sae;

        return [
            FileUpload::make('logo')
                ->preserveFilenames()
                ->disk('public')
                ->directory(Str::slug($sae_name) . '/' . 'Livrable_projet/' . $this->entrepreneur->nom_complet)
                ->visibility('public')
                ->columns(1),
            FileUpload::make('affiche')
                ->preserveFilenames()
                ->disk('public')
                ->directory(Str::slug($sae_name) . '/' . 'Livrable_projet/' . $this->entrepreneur->nom_complet)
                ->visibility('public')
                ->columns(1),
        ];
    }
}
