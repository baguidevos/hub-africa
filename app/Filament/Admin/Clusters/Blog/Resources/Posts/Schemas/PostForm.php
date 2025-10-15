<?php

namespace App\Filament\Admin\Clusters\Blog\Resources\Posts\Schemas;

use App\Enums\PostStatusEnum;
use App\Models\Sae;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    Section::make([
                        TextInput::make('title')
                            ->reactive()
                            ->live(onBlur: true)
                            // ->afterStateUpdated(fn (Get $get, Set $set) => $set('slug', str($get('title'))->slug()))
                            ->afterStateUpdatedJs(
                                <<<'Js'
                            $set('slug', $state.toString()
                            .toLowerCase()
                            .trim()
                            .replace(/[^a-z0-9 -]/g, '')
                            .replace(/\s+/g, '-')
                            .replace(/-+/g, '-'));
        Js
                            )
                            ->required(),
                        TextInput::make('slug')
                            ->readOnly()
                            ->required(),
                        FileUpload::make('thumbnail')
                            ->preserveFilenames()
                            ->columnSpanFull()
                            ->disk('public')
                            ->visibility('public')
                            ->required()
                            ->directory(function (Get $get) {
                                $sae = Sae::firstWhere('id', $get('sae_id'));
                                if (! $sae) {

                                    // str(Sae::firstWhere('id', $get('sae_id'))->nom_sae)->slug().'/blog')
                                    Notification::make()
                                        ->title("Veuillez d'abord sélectionner une SAE")
                                        ->warning()
                                        ->send();

                                    return;
                                }

                                return $sae ?? str($sae->nom_sae)->slug().'/Blog';
                            }),
                        RichEditor::make('content')
                            ->required()
                            ->columnSpanFull(),
                    ])->columnSpan(2)->columns(2),
                    Section::make([
                        Select::make('sae_id')
                            ->relationship('sae', 'nom_sae')
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('status')
                            ->options(PostStatusEnum::class)
                            ->native(false)
                            ->required()
                            ->default(PostStatusEnum::DRAFT),
                        //                        Select::make('user_id')
                        //                            ->relationship('user', 'name')
                        //                            ->native(false)
                        //                            ->searchable()
                        //                            ->preload()
                        //                            ->required(),
                        Select::make('post_category_id')
                            ->relationship('category', 'name', modifyQueryUsing: function (Builder $query, Get $get) {
                                $saeId = $get('sae_id');
                                if ($saeId) {
                                    $sae = Sae::find($saeId);
                                    if ($sae) {
                                        $query->whereBelongsTo($sae);
                                    }
                                }
                                // $query->whereBelongsTo(Sae::firstWhere('id', $get('sae_id')));
                            })
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('tags')
                            ->relationship('tags', 'libelle', modifyQueryUsing: function (Builder $query, Get $get) {
                                $saeId = $get('sae_id');
                                if ($saeId) {
                                    $sae = Sae::find($saeId);
                                    if ($sae) {
                                        $query->whereBelongsTo($sae);
                                    }
                                }
                                // $query->whereBelongsTo(Sae::firstWhere('id', $get('sae_id')));
                            })
                            ->native(false)
                            ->searchable()
                            ->multiple()
                            ->preload()
                            ->required(),
                    ])->columnSpan(1),
                ])->columns(3)->columnSpanFull(),

            ]);
    }
}
