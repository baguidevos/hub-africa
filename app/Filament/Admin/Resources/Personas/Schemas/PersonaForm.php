<?php

namespace App\Filament\Admin\Resources\Personas\Schemas;

use App\Enums\GenreEnum;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Schema;
use phpDocumentor\Reflection\Types\This;

class PersonaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(
            self::getFormSchema()
        );
    }


    public static function getFormSchema(): array
    {
        return [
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
                    ->placeholder('(+228) 92407089')
//                    ->prefix('+228')
//                    ->validationMessages(['required' => 'Ce champ est obligatoire'])
                    ->columnSpan(2),
            ])->columns(3)->label('telephone'),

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
            Checkbox::make('conditions_utilisation')
                ->required()
                ->accepted()
                ->validationMessages(['accepted' => 'Vous devez accepter les conditions d\'utilisation']),

        ];
//                TextInput::make('user_id')
//                    ->required()
//                    ->numeric(),
//                TextInput::make('type_persona_id')
//                    ->required()
//                    ->numeric(),
//                TextInput::make('nom')
//                    ->required(),
//                TextInput::make('prenom')
//                    ->required(),
//                TextInput::make('telephone')
//                    ->tel(),
//                Select::make('genre')
//                    ->searchable()
//                    ->options(GenreEnum::class)
//                    ->required(),
//                TextInput::make('profession')
//                    ->required(),
//                TextInput::make('nationalite')
//                    ->required(),
//                TextInput::make('adresse')
//                    ->required(),
//                TextInput::make('pays_residence')
//                    ->required(),
//                Toggle::make('statut_approbation')
//                    ->required(),
//                Toggle::make('conditions_utilisation')
//                    ->required(),
//            ];
    }
}
