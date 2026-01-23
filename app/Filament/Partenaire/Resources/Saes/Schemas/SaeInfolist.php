<?php

namespace App\Filament\Partenaire\Resources\Saes\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;

class SaeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Header Section
                // Section::make()
                //     ->schema([
                //         Flex::make([
                //             Group::make([
                //                 ImageEntry::make('logo')
                //                     ->hiddenLabel()
                //                     ->circular()
                //                     ->height(100),
                //                 TextEntry::make('nom_sae')
                //                     ->size('3xl')
                //                     ->weight(FontWeight::Bold)
                //                     ->columnSpanFull(),
                //             ]),
                //             Group::make([
                //                 TextEntry::make('nom_universite')
                //                     ->label('Université')
                //                     ->icon(Heroicon::OutlinedAcademicCap)
                //                     ->iconColor('primary')
                //                     ->weight(FontWeight::SemiBold),
                //                 TextEntry::make('email_sae')
                //                     ->label('Email de contact')
                //                     ->icon(Heroicon::OutlinedEnvelope)
                //                     ->iconColor('primary')
                //                     ->copyable(),
                //             ]),
                //         ])->from('lg'),
                //     ])
                //     ->columnSpanFull(),

                // // Main Content Grid
                // Grid::make(2)
                //     ->schema([
                //         // Left Column: Vision & Mission
                //         Group::make([
                //             Section::make('Vision')
                //                 ->icon(Heroicon::OutlinedLightBulb)
                //                 ->iconColor('primary')
                //                 ->schema([
                //                     TextEntry::make('vision')
                //                         ->hiddenLabel()
                //                         ->prose(),
                //                 ]),
                //             Section::make('Mission')
                //                 ->icon(Heroicon::OutlinedRocketLaunch)
                //                 ->iconColor('primary')
                //                 ->schema([
                //                     TextEntry::make('mission')
                //                         ->hiddenLabel()
                //                         ->prose(),
                //                 ]),
                //         ])->columnSpan(1),

                //         // Right Column: Objectifs
                //         Section::make('Objectifs')
                //             ->icon(Heroicon::OutlinedCheckCircle)
                //             ->iconColor('success')
                //             ->schema([
                //                 TextEntry::make('objectifs')
                //                     ->hiddenLabel()
                //                     ->prose(),
                //             ])
                //             ->columnSpan(1),
                //     ])->columnSpanFull(),

                // // Services & Description
                // Section::make('Services & Description')
                //     ->icon(Heroicon::OutlinedRectangleStack)
                //     ->iconColor('primary')
                //     ->schema([
                //         Grid::make(1)
                //             ->schema([
                //                 TextEntry::make('services')
                //                     ->label('Services proposés')
                //                     ->html()
                //                     ->prose(),
                //                 TextEntry::make('description')
                //                     ->label('À propos de nous')
                //                     ->html()
                //                     ->prose(),
                //             ]),
                //     ])
                //     ->columnSpanFull(),

            ]);
    }
}
