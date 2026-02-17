<?php

namespace App\Filament\Admin\Resources\Projets\Schemas;

use App\Enums\DomaineProjetEnum;
use App\Enums\NiveauAccompagnementEnum;
use App\Enums\ODDEnum;
use App\Models\Sae;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ProjetForm
{
    public static function getProjectForm($files_components): array
    {
        // dump(fn($record) => $record);
        return [
            // Select::make('entrepreneur_id')
            //     ->relationship('entrepreneur', 'id')
            //     ->required(),

        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                self::getTitleAndFilesSection(self::getAfficheAndLogoFieldForAdminPanel()),
                self::getProjectDetailSection(),
                self::getFinanceSection(),
            ])->columns(1);
    }

    private static function getRichEditorComponent(string $fieldName)
    {

        return MarkdownEditor::make($fieldName)
            // ->toolbarButtons([
            //     'bold',
            //     'italic',
            //     'underline',
            //     'h2',
            //     'h3',
            //     'alignStart',
            //     'alignCenter',
            //     'alignEnd',
            //     'bulletList',
            //     'orderedList',
            //     'undo',
            //     'redo',
            // ])
            ->required()
            ->validationMessages(['required' => "Ce champ $fieldName est obligatoire"]);
    }

    public static function getAfficheAndLogoFormDependOnPage($components): array
    {
        return $components;
        // return match ($component) {
        //     'register' => self::getAfficheAndLogoFieldForRegisterForm(),
        //     'coach' => self::getAfficheAndLogoFieldForCoachPanel(),
        //     'sae' => self::getAfficheAndLogoFieldForSaePanel(),
        //     // 'entrepreneur' => self::getAfficheAndLogoFieldForEntrepreneurPanel(),
        //     default => [],
        // };
    }

    public static function getAfficheAndLogoFieldForAdminPanel()
    {
        return [
            FileUpload::make('logo')
                ->preserveFilenames()
                ->disk('public')
                ->visibility('public')
                ->directory(function ($operation, $record) {

                    if ($operation === 'edit' && $record) {
                        $entrepreneur = $record->entrepreneur?->load('sae');
                        $sae_nom = Str::slug($entrepreneur->sae?->nom_sae);

                        return $sae_nom . '/' . 'Livrable_projet/' . $entrepreneur->nom_complet;
                    }
                })
                ->deleteUploadedFileUsing(function ($file) {
                    Storage::disk('public')->delete($file);
                })
                ->previewable(true)
                ->columns(1),
            FileUpload::make('affiche')
                ->preserveFilenames()
                ->disk('public')
                ->visibility('public')
                ->previewable(true)
                ->deleteUploadedFileUsing(function ($file) {
                    Storage::disk('public')->delete($file);
                })
                ->directory(function ($operation, $record) {

                    if ($operation === 'edit' && $record) {
                        $entrepreneur = $record->entrepreneur?->load('sae');
                        $sae_nom = Str::slug($entrepreneur->sae?->nom_sae);

                        return $sae_nom . '/' . 'Livrable_projet/' . $entrepreneur->nom_complet;
                    }
                })
                ->columns(1),
        ];
    }

    public static function getAfficheAndLogoFieldForCoachPanel()
    {
        $sae_name = Auth::user()->sae?->nom_sae;

        return [
            FileUpload::make('logo')
                ->preserveFilenames()
                ->disk('public')
                // ->directory($sae_name.'/'.'Livrable_projet/'.$get('nom_du_projet').'/logo')
                ->visibility('public')
                ->columns(1),
            FileUpload::make('affiche')
                ->preserveFilenames()
                ->disk('public')
                // ->directory('projets/'.$get('nom_du_projet').'/affiche')
                ->visibility('public')
                ->columns(1),
        ];
    }

    public static function getAfficheAndLogoFieldForSaePanel()
    {
        $sae_name = Auth::user()->sae?->nom_sae;

        return [
            FileUpload::make('logo')
                ->preserveFilenames()
                // ->disk('public')
                // ->directory($sae_name.'/'.'Livrable_projet/'.$get('nom_du_projet').'/logo')
                ->visibility('public')
                ->columns(1),
            FileUpload::make('affiche')
                ->preserveFilenames()
                ->disk('public')
                // ->directory($sae_name.'/'.'Livrable_projet/'.$get('nom_du_projet').'/affiche')
                ->visibility('public')
                ->columns(1),
        ];
    }

    public static function getTitleAndFilesSection(array $files): Section
    {
        return Section::make('Le logo et l\'affiche de votre projet')
            ->icon(Heroicon::MapPin)
            ->iconColor('info')
            ->components(
                [
                    TextInput::make('nom_du_projet')
                        ->label('Nom du projet')
                        ->required()
                        ->validationMessages(['required' => 'Le nom du projet est obligatoire'])
                        ->columnSpanFull(),
                    // TODO: je dois générer after le m et des dossiers du fichier en me basant sur le dernier projet existant
                    ...$files,
                ]
            )
            ->columns(2);
    }

    public static function getProjectDetailSection(): Section
    {
        return Section::make('Les détails de votre projet, soyez précis et concis')
            ->icon(Heroicon::Document)
            ->iconColor('danger')
            ->components(
                [
                    Grid::make(3)
                        ->components([
                            // TextInput::make('domaine_projet')
                            // ->default('N/D')
                            // ->afterStateHydrated(function($state, $get, $set, $record, $operation){

                            //     if($operation === 'edit' && $record){
                            //          dd($operation, $record);
                            //         return $set('rest', $record->nom_du_projet);
                            //     }
                            //     return $state;
                            // }),
                            Select::make('domaine_projet')
                                ->label('Domaine du projet')
                                ->options(DomaineProjetEnum::class)
                                ->searchable()
                                ->native(false)
                                ->required()
                                ->validationMessages(['required' => 'Le domaine du projet est obligatoire']),
                            Select::make('odd')
                                ->label('ODD')
                                ->native(false)
                                ->searchable()
                                ->multiple()
                                ->options(ODDEnum::class)
                                ->required()
                                ->validationMessages(['required' => 'Veuillez sélectionner au moins un ODD']),
                            Select::make('etape_actuelle')
                                ->native(false)
                                ->searchable()
                                ->options(NiveauAccompagnementEnum::class)
                                ->default(NiveauAccompagnementEnum::Incubation)
                                ->required()
                                ->validationMessages(['required' => 'L\'étape actuelle est obligatoire'])
                                ->hintAction(
                                    Action::make('explanation')
                                        ->icon('heroicon-m-question-mark-circle')
                                        ->label('En savoir plus')
                                        ->color('warning')
                                        ->modalHeading('Les étapes d\'accompagnement')
                                        ->modalContent(fn() => new HtmlString('
                                            <div class="p-4 space-y-4 text-lg leading-relaxed text-gray-600 dark:text-gray-400">
                                                <p>🚀 <strong>Préincubation</strong><br>
                                                Vous êtes à l’étape d’idée ou de prototypage. Vous cherchez à valider votre concept.</p>
                                                
                                                <p>🌱 <strong>Incubation</strong><br>
                                                Vous avez déjà validé votre prototype et votre modèle économique. Vous souhaitez maintenant être accompagné vers le marché.</p>
                                                
                                                <p>📈 <strong>Accélération</strong><br>
                                                Vous maîtrisez déjà votre marché, vous êtes en croissance et vous souhaitez mobiliser des ressources pour passer à l’échelle.</p>
                                            </div>
                                        '))
                                        ->modalCancelActionLabel('Fermer')
                                        ->modalSubmitAction(false)
                                ),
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
            )->columns(2);
    }

    public static function getFinanceSection(): Section
    {
        return Section::make('Finances')
            ->icon(Heroicon::CurrencyDollar)
            ->iconColor('primary')
            ->columns(3)
            ->components([
                Checkbox::make('a_leve_des_fonds')
                    ->inline()
                    ->reactive()
                    ->skipRenderAfterStateUpdated()
                    ->belowContent(Html::make(str('**Cochez cette case si vous avez déjà fais de la levée de fonds**')
                        ->markdown()
                        ->sanitizeHtml())),
                TextInput::make('montant_levee_fonds')
                    ->numeric()
                    ->belowContent(Html::make(str('**Le montant que vous avez lévé en FCFA**')
                        ->markdown()
                        ->sanitizeHtml()))
                    ->visibleJs(<<<'JS'
                                $get('a_leve_des_fonds') === true
                        JS
                    )
                    ->default(0),
                TextInput::make('montant_investi')
                    ->label('Apport personnel dans le projet')
                    ->belowContent(Html::make(str("**La somme que vous avez vous même investie jusqu'ici**")
                        ->markdown()
                        ->sanitizeHtml())
                        ->extraAttributes(['class' => 'text-red-800']))
                    ->numeric(),
            ]);
    }
}
