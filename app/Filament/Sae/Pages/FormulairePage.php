<?php

namespace App\Filament\Sae\Pages;

use App\Filament\Resources\Formulaires\Schemas\FormulaireForm;
use App\Filament\Sae\Resources\Forms\Schemas\FormForm;
use App\Models\Form;
use App\Models\Formulaire;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class FormulairePage extends Page
{
    protected string $view = 'filament.pages.formulaire-page';
    protected static string | UnitEnum | null $navigationGroup = 'Appels a candidature';
    protected static string | BackedEnum | null $navigationIcon = Heroicon::ClipboardDocumentList;
    protected static ?string $navigationLabel = 'Formulaire';


    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        // return !Auth::guest();
        return false;
    }

    public function mount(): void
    {
        $this->form->fill($this->getRecord()?->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return FormForm::configure($schema)
            ->record($this->getRecord())
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $data['sae_id'] = Auth::user()->sae->id;
        $data['user_id'] = Auth::user()->id;

        // dd($data);

        $record = $this->getRecord();

        if (! $record) {
            $record = new Form();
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

    public function getRecord(): ?Form
    {
        // ds(Form::where('sae_id', Auth::user()->sae->id)->get(), Auth::user()->sae->id);
        return Form::query()
            ->firstWhere('sae_id', Auth::user()->sae->id);
    }
}
