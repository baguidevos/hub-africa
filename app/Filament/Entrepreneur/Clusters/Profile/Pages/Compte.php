<?php

namespace App\Filament\Entrepreneur\Clusters\Profile\Pages;

use App\Filament\Entrepreneur\Clusters\Profile\ProfileCluster;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconSize;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class Compte extends Page implements HasSchemas
{

    use InteractsWithSchemas;

    protected string $view = 'filament.coachs.pages.compte';

    protected static ?string $cluster = ProfileCluster::class;

    protected static ?string $navigationLabel = "Informations de compte";

    protected ?string $heading = "Informations de compte";

    public ?array $data = [];

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informations de compte')
                ->schema([
                    TextInput::make('nom')
                        ->label(__('Nom'))
                        ->required()
                        ->validationMessages(['required' => 'Ce champ est obligatoire']),
                    TextInput::make('prenom')
                        ->label(__('Prénom'))
                        ->required()
                        ->validationMessages(['required' => 'Ce champ est obligatoire']),
                    TextInput::make('email')
                        ->label(__('filament-panels::auth/pages/register.form.email.label'))
                        ->email()
                        ->required()
                        ->validationMessages(['required' => 'Ce champ est obligatoire'])
                        ->maxLength(255)
                        ->unique('entrepreneurs', 'email'),
                    $this->sauvegarder(),

                ])
                ->icon(Heroicon::OutlinedUser)
                ->iconSize(IconSize::TwoExtraLarge)
                ->iconColor('info')
                ->columnSpanFull(),
        ])
            ->statePath('data')
            ->record(Auth::guard('entrepreneur')->user());
    }

    public function mount(): void
    {

        $this->form->fill(Auth::guard('entrepreneur')->user()->attributesToArray());
    }

    public function sauvegarder()
    {

        return Action::make('Sauvegarder')
            //TODO: Implémenter cette fonctionnalité de modification côté SAE, COACH et entrepreneur
            ->action(function (){
        $data = $this->form->getState();
                dd($this->data);
            });
    }


}
