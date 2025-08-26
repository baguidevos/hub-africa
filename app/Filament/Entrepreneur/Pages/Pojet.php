<?php

namespace App\Filament\Entrepreneur\Pages;

use App\Filament\Admin\Resources\Projets\Schemas\ProjetForm;
use App\Models\Projet;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class Pojet extends Page
{
    protected string $view = 'filament.entrepreneur.pages.pojet';

//    protected static ?string $navigationLabel = 'Projet';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->getRecord()?->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return ProjetForm::configure($schema)
            ->record($this->getRecord())
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $data['entrepreneur_id'] = Auth::guard('entrepreneur')->user()->id;

        $record = $this->getRecord();

        if (! $record) {
            $record = new Projet();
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

    public function getRecord(): ?Projet
    {
        return Projet::query()
            ->where('entrepreneur_id', Auth::guard('entrepreneur')->user()->id)
            ->first();
    }

}
