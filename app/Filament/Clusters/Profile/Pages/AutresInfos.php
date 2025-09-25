<?php

namespace App\Filament\Clusters\Profile\Pages;

use App\Enums\GenreEnum;
use App\Filament\Clusters\Profile\ProfileCluster;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconSize;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;

class AutresInfos extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.coachs.clusters.profile.pages.mot-de-passe';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::UserCircle;
    protected static ?int $navigationSort = 2;

    protected ?string $heading = "Autres informations personnelles";

    protected static ?string $navigationLabel = "Informations personnelles";

    public ?array $data = [];

    protected static ?string $cluster = ProfileCluster::class;


    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Autres Informations')
                    ->icon(Heroicon::UserCircle)
                    ->iconSize(IconSize::TwoExtraLarge)
                    ->iconColor('danger')->columns(2)
                    ->components([
                        TextInput::make('nom')
                            ->hidden(true)
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
                        TextInput::make('prenom')
                            ->hidden(true)
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
                        FusedGroup::make([
                            Select::make('indicatif')
                                ->options([
                                    '+228' => '+228 (Togo)',
                                    '+229' => '+229 (Bénin)'
                                ]),
                            TextInput::make('telephone')
                                ->label('Téléphone')
                                ->placeholder('(+228) 92407089')
                                ->columnSpan(2),
                        ])->columns(3)->label('Téléphone'),

                        Select::make('genre')
                            ->options(GenreEnum::class)
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
                        TextInput::make('profession')
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
                        TextInput::make('nationalite')
                            ->required(),
                        TextInput::make('adresse')
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
                        TextInput::make('pays_residence')
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
//                                    Toggle::make('statut_approbation')
//                                        ->required(),

                        $this->sauvegarder()
                    ])
            ])
            ->statePath('data')
            ->record(Auth::user());
    }

    public function mount(): void
    {
        $this->form->fill(Auth::user()->attributesToArray());
    }

    public function sauvegarder()
    {
        return Action::make('Sauvegarder')
            ->action(function () {
                $data = $this->form->getState();
                dd($this->form->getState());
            });
    }

}
