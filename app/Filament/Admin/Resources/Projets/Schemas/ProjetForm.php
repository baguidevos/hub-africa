<?php

namespace App\Filament\Admin\Resources\Projets\Schemas;

use App\Enums\NiveauAccompagnementEnum;
use App\Models\Sae;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ProjetForm
{

    public static function getProjectForm(): array
    {
        return [
            // Select::make('entrepreneur_id')
            //     ->relationship('entrepreneur', 'id')
            //     ->required(),

            Section::make('Le logo et l\'affiche de votre projet')
                ->icon(Heroicon::MapPin)
                ->iconColor('info')
                ->components(
                    [
                        TextInput::make('nom_du_projet')
                            ->required()
                        ->columnSpanFull(),
                        //TODO: je dois générer after le m et des dossiers du fichier en me basant sur le dernier projet existant
                        FileUpload::make('logo')
                            ->preserveFilenames()
                            ->disk('public')
                            ->directory(fn(Get $get) => Sae::find($get('sae_provenance'))?->nom_sae.'/'.'projets/'.$get('nom').'_'.$get('prenom'))
                            ->visibility('public')
                            ->columns(1),
                        FileUpload::make('affiche')
                            ->preserveFilenames()
                            ->disk('public')
                            ->directory(fn(Get $get) => Sae::find($get('sae_provenance'))?->nom_sae.'/'.'projets/'.$get('nom').'_'.$get('prenom'))
                            ->visibility('public')
                            ->columns(1),
                    ]
                )
                ->columns(2),
            Section::make('Les détails de votre projet, soyez précis et concis')
                ->icon(Heroicon::Document)
                ->iconColor('danger')
                ->components(
                    [
                        Grid::make(3)
                            ->components([
                                TextInput::make('domaine_projet'),
                                TextInput::make('odd'),
                                Select::make('etape_actuelle')
                                    ->native(false)
                                ->options(NiveauAccompagnementEnum::class),
                            ])->columnSpanFull(),
                        self::getRichEditorComponent('problematique'),
                        self::getRichEditorComponent('presentation_produit_service'),
                        self::getRichEditorComponent('segments_clients'),
                        self::getRichEditorComponent('proposition_valeur'),
                        self::getRichEditorComponent('resume_projet'),
                        self::getRichEditorComponent('pitch_projet'),
                        self::getRichEditorComponent('prochaines_etapes'),
                        self::getRichEditorComponent('ce_que_vous_avez_realise'),
                        self::getRichEditorComponent('blocages'),
                    ]
                )->columns(2),
            Section::make('Finances')
                ->icon(Heroicon::CurrencyDollar)
                ->iconColor('primary')
                ->columns(3)
                ->components([
                    Checkbox::make('a_leve_des_fonds')
                        ->inline()
                        ->reactive()
                        ->skipRenderAfterStateUpdated()
                        ->belowContent(Html::make(str("**Cochez cette case si vous avez déjà fais de la levée de fonds**")
                            ->markdown()
                            ->sanitizeHtml())),
                    TextInput::make('montant_levee_fonds')
                        ->numeric()
                        ->belowContent(Html::make(str("**Le montant que vous avez lévé en FCFA**")
                            ->markdown()
                            ->sanitizeHtml()))
                        ->visibleJs(<<<'JS'
                                $get('a_leve_des_fonds') === true
                        JS
                        )
                        ->default(0),
                    TextInput::make('montant_investi')
                        ->belowContent(Html::make(str("**La somme que vous avez vous même investie jusqu'ici**")
                            ->markdown()
                            ->sanitizeHtml())
                            ->extraAttributes(['class' => 'text-red-800']))
                        ->numeric(),
                ])

        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(self::getProjectForm())->columns(1);
    }


    private static function getRichEditorComponent(string $fieldName)
    {

        return RichEditor::make($fieldName)
            ->toolbarButtons([
                ['bold', 'italic', 'underline'],
                ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                ['bulletList', 'orderedList'],
                ['undo', 'redo'],
            ]);
    }
}
