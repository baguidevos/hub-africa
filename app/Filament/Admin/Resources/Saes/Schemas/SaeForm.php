<?php

namespace App\Filament\Admin\Resources\Saes\Schemas;

use App\Livewire\RegistrationForm;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class SaeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // TextInput::make('nom_sae')
                //     ->required(),
                // TextInput::make('nom_universite')
                //     ->default('Aucune'),
                // TextInput::make('email')
                //     ->label('Email address')
                //     ->email()
                //     ->required(),
                // TextInput::make('logo')
                //     ->required(),
                // Textarea::make('vision')
                //     ->required()
                //     ->columnSpanFull(),
                // Textarea::make('mission')
                //     ->required()
                //     ->columnSpanFull(),
                // Textarea::make('objectifs')
                //     ->required()
                //     ->columnSpanFull(),
                // Textarea::make('services')
                //     ->required()
                //     ->columnSpanFull(),
                // Textarea::make('description')
                //     ->required()
                //     ->columnSpanFull(),
                 Grid::make(3)
                        ->components(

                    RegistrationForm::getSaeSchema())
                    ->columnSpanFull()
            ]);
    }
}
