<?php

namespace App\Filament\Sae\Resources\Forms\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class FormForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('form_configuration')
                    ->tabs([
                        // =====================
                        // ONGLET GÉNÉRAL
                        // =====================
                        Tabs\Tab::make('Général')
                            ->icon(Heroicon::InformationCircle)
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        Section::make('Informations générales')
                                            ->description('Définissez les éléments de base de votre formulaire.')
                                            ->icon(Heroicon::OutlinedDocumentText)
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Titre du formulaire')
                                                    ->required()
                                                    ->placeholder('Ex: Candidature Programme Alpha')
                                                    ->validationMessages([
                                                        'required' => 'Le titre du formulaire est obligatoire',
                                                    ])
                                                    ->maxLength(255)
                                                    ->columnSpanFull(),

                                                Textarea::make('description')
                                                    ->label('Description courte')
                                                    ->placeholder('Entrez une description pour aider les candidats...')
                                                    ->rows(3)
                                                    ->columnSpanFull(),
                                            ])->columnSpan(1),

                                        Section::make('Paramètres de publication')
                                            ->description('Contrôlez la visibilité et la clôture.')
                                            ->icon(Heroicon::OutlinedGlobeAlt)
                                            ->schema([
                                                Toggle::make('is_active')
                                                    ->label('Statut Actif')
                                                    ->onColor('success')
                                                    ->offColor('danger')
                                                    ->default(true)
                                                    ->helperText('Si désactivé, le formulaire ne sera pas accessible.'),

                                                DateTimePicker::make('closes_at')
                                                    ->label('Date et heure de clôture')
                                                    ->minDate(Carbon::now())
                                                    ->native(false)
                                                    ->prefixIcon(Heroicon::Calendar)
                                                    ->validationMessages([
                                                        'required' => 'La date de clôture est obligatoire',
                                                        'after_or_equal' => "La date doit être dans le futur."
                                                    ])
                                                    ->required()
                                                    ->helperText('Le formulaire sera automatiquement fermé à cette date.'),
                                            ])->columnSpan(1),
                                    ]),
                            ]),

                        // =====================
                        // ONGLET CHAMPS (✅ JSON)
                        // =====================
                        Tabs\Tab::make('Champs')
                            ->icon(Heroicon::Bars3BottomLeft)
                            ->schema([
                                Section::make('Construction du formulaire')
                                    ->description('Structurez votre formulaire en ajoutant des sections et des champs.')
                                    ->schema([
                                        // ✅ BUILDER POUR STOCKAGE JSON
                                        Builder::make('corps_formulaire')
                                            ->label('Structure du formulaire')
                                            ->addActionLabel('Ajouter une nouvelle section')
                                            ->blockNumbers(false)
                                            ->collapsible()
                                            ->collapsed(fn($state) => count($state ?? []) > 1)
                                            ->blocks([
                                                Block::make('section')
                                                    ->label(function (?array $state): string {
                                                        if ($state === null) {
                                                            return 'Nouvelle section';
                                                        }

                                                        return ($state['nom_section'] ?? 'Sans titre') . ' (Section)';
                                                    })
                                                    ->icon(Heroicon::QueueList)
                                                    ->schema([
                                                        TextInput::make('nom_section')
                                                            ->label('Titre de la section')
                                                            ->placeholder('Ex: Informations personnelles')
                                                            ->live(onBlur: true)
                                                            ->validationMessages([
                                                                'required' => 'Le nom de la section est obligatoire',
                                                            ])
                                                            ->required(),
                                                        Builder::make('fields_definition')
                                                            ->label('Champs de la section')
                                                            ->blocks([
                                                                self::getTextFieldBlock(),
                                                                self::getTextareaFieldBlock(),
                                                                self::getEmailFieldBlock(),
                                                                self::getNumberFieldBlock(),
                                                                self::getSelectFieldBlock(),
                                                                self::getRadioFieldBlock(),
                                                                self::getCheckboxFieldBlock(),
                                                                self::getDateFieldBlock(),
                                                                self::getTimeFieldBlock(),
                                                                self::getFileFieldBlock(),
                                                                self::getUrlFieldBlock(),
                                                            ])
                                                            ->blockNumbers(false)
                                                            ->reorderable()
                                                            ->collapsible()
                                                            ->cloneable()
                                                            // ->gridContainer()
                                                            ->addActionLabel('Ajouter un champ spécifique')
                                                            ->columnSpanFull(),
                                                    ]),
                                            ]),
                                    ]),

                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    // =====================
    // BLOCS DE CHAMPS POUR LE BUILDER
    // =====================

    private static function getTextFieldBlock(): Builder\Block
    {
        return Builder\Block::make('text')
            ->label('Champ texte (Ligne simple)')
            ->icon(Heroicon::OutlinedPencilSquare)
            ->schema([
                Hidden::make('id')
                    ->default(fn() => 'field_' . uniqid()),
                Hidden::make('type')
                    ->default('text'),
                TextInput::make('label')
                    ->label('Libellé')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('placeholder')
                    ->label('Placeholder'),
                Textarea::make('help_text')
                    ->label('Texte d\'aide')
                    ->rows(2),
                Toggle::make('is_required')
                    ->label('Champ obligatoire')
                    ->default(false),
                TextInput::make('validation.min_length')
                    ->label('Longueur minimale')
                    ->numeric(),
                TextInput::make('validation.max_length')
                    ->label('Longueur maximale')
                    ->numeric(),
            ])->columns(2);
    }

    private static function getTextareaFieldBlock(): Builder\Block
    {
        return Builder\Block::make('textarea')
            ->label('Zone de texte (Multi-lignes)')
            ->icon(Heroicon::OutlinedDocumentText)
            ->schema([
                Hidden::make('id')
                    ->default(fn() => 'field_' . uniqid()),
                Hidden::make('type')
                    ->default('textarea'),
                TextInput::make('label')
                    ->label('Libellé')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('placeholder')
                    ->label('Placeholder'),
                TextInput::make('rows')
                    ->label('Nombre de lignes')
                    ->numeric()
                    ->default(3),
                Toggle::make('is_required')
                    ->label('Champ obligatoire')
                    ->default(false),
                TextInput::make('validation.max_length')
                    ->label('Longueur maximale')
                    ->numeric(),
            ])->columns(2);
    }

    private static function getEmailFieldBlock(): Builder\Block
    {
        return Builder\Block::make('email')
            ->label('Adresse Email')
            ->icon(Heroicon::OutlinedAtSymbol)
            ->schema([
                Hidden::make('id')
                    ->default(fn() => 'field_' . uniqid()),
                Hidden::make('type')
                    ->default('email'),
                TextInput::make('label')
                    ->label('Libellé')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('placeholder')
                    ->label('Placeholder')
                    ->default('votre@email.com'),
                Textarea::make('help_text')
                    ->label('Texte d\'aide')
                    ->rows(2),
                Toggle::make('is_required')
                    ->label('Champ obligatoire')
                    ->default(false),
            ])->columns(2);
    }

    private static function getNumberFieldBlock(): Builder\Block
    {
        return Builder\Block::make('number')
            ->label('Nombre / Chiffre')
            ->icon(Heroicon::OutlinedHashtag)
            ->schema([
                Hidden::make('id')
                    ->default(fn() => 'field_' . uniqid()),
                Hidden::make('type')
                    ->default('number'),
                TextInput::make('label')
                    ->label('Libellé')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('placeholder')
                    ->label('Placeholder'),
                TextInput::make('validation.min')
                    ->label('Valeur minimale')
                    ->numeric(),
                TextInput::make('validation.max')
                    ->label('Valeur maximale')
                    ->numeric(),
                TextInput::make('validation.step')
                    ->label('Pas')
                    ->numeric()
                    ->default(1),
                Toggle::make('is_required')
                    ->label('Champ obligatoire')
                    ->default(false),
            ])->columns(2);
    }

    private static function getSelectFieldBlock(): Builder\Block
    {
        return Builder\Block::make('select')
            ->label('Liste de sélection')
            ->icon(Heroicon::OutlinedListBullet)
            ->schema([
                Hidden::make('id')
                    ->default(fn() => 'field_' . uniqid()),
                Hidden::make('type')
                    ->default('select'),
                TextInput::make('label')
                    ->label('Libellé')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_required')
                    ->label('Champ obligatoire')
                    ->default(false),
                Repeater::make('options')
                    ->label('Options')
                    ->table([
                        Repeater\TableColumn::make('value'),
                        Repeater\TableColumn::make('label'),
                    ])
                    ->schema([
                        TextInput::make('value')
                            ->label('Valeur')
                            ->required(),
                        TextInput::make('label')
                            ->label('Libellé')
                            ->required(),
                    ])
                    ->defaultItems(3)
                    ->itemLabel(fn(array $state): ?string => $state['label'] ?? $state['value'] ?? null)
                    ->columnSpanFull(),
            ]);
    }

    private static function getRadioFieldBlock(): Builder\Block
    {
        return Builder\Block::make('radio')
            ->label('Choix unique (Radio)')
            ->icon(Heroicon::OutlinedCheckCircle)
            ->schema([
                Hidden::make('id')
                    ->default(fn() => 'field_' . uniqid()),
                Hidden::make('type')
                    ->default('radio'),
                TextInput::make('label')
                    ->label('Libellé')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_required')
                    ->label('Champ obligatoire')
                    ->default(false),
                Repeater::make('options')
                    ->label('Options')
                    ->table([
                        Repeater\TableColumn::make('value'),
                        Repeater\TableColumn::make('label'),
                    ])
                    ->schema([
                        TextInput::make('value')
                            ->label('Valeur')
                            ->required(),
                        TextInput::make('label')
                            ->label('Libellé')
                            ->required(),
                    ])
                    ->defaultItems(3)
                    ->itemLabel(fn(array $state): ?string => $state['label'] ?? $state['value'] ?? null)
                    ->columnSpanFull(),
            ]);
    }

    private static function getCheckboxFieldBlock(): Builder\Block
    {
        return Builder\Block::make('checkbox')
            ->label('Choix multiples (Checkbox)')
            ->icon(Heroicon::OutlinedSquaresPlus)
            ->schema([
                Hidden::make('id')
                    ->default(fn() => 'field_' . uniqid()),
                Hidden::make('type')
                    ->default('checkbox'),
                TextInput::make('label')
                    ->label('Libellé')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_required')
                    ->label('Au moins une option obligatoire')
                    ->default(false),
                TextInput::make('validation.min_choices')
                    ->label('Nombre minimum de choix')
                    ->numeric(),
                TextInput::make('validation.max_choices')
                    ->label('Nombre maximum de choix')
                    ->numeric(),
                Repeater::make('options')
                    ->label('Options')
                    ->table([
                        Repeater\TableColumn::make('value'),
                        Repeater\TableColumn::make('label'),
                    ])
                    ->schema([
                        TextInput::make('value')
                            ->label('Valeur')
                            ->required(),
                        TextInput::make('label')
                            ->label('Libellé')
                            ->required(),
                    ])
                    ->defaultItems(3)
                    ->itemLabel(fn(array $state): ?string => $state['label'] ?? $state['value'] ?? null)
                    ->columnSpanFull(),
            ]);
    }

    private static function getDateFieldBlock(): Builder\Block
    {
        return Builder\Block::make('date')
            ->label('Sélection de date')
            ->icon(Heroicon::OutlinedCalendar)
            ->schema([
                Hidden::make('id')
                    ->default(fn() => 'field_' . uniqid()),
                Hidden::make('type')
                    ->default('date'),
                TextInput::make('label')
                    ->label('Libellé')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_required')
                    ->label('Champ obligatoire')
                    ->default(false),
                DatePicker::make('validation.min_date')
                    ->label('Date minimale'),
                DatePicker::make('validation.max_date')
                    ->label('Date maximale'),
            ])->columns(2);
    }

    private static function getTimeFieldBlock(): Builder\Block
    {
        return Builder\Block::make('time')
            ->label('Sélection d\'heure')
            ->icon(Heroicon::OutlinedClock)
            ->schema([
                Hidden::make('id')
                    ->default(fn() => 'field_' . uniqid()),
                Hidden::make('type')
                    ->default('time'),
                TextInput::make('label')
                    ->label('Libellé')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_required')
                    ->label('Champ obligatoire')
                    ->default(false),
            ]);
    }

    private static function getFileFieldBlock(): Builder\Block
    {
        return Builder\Block::make('file')
            ->label('Téléchargement de fichier')
            ->icon(Heroicon::OutlinedCloudArrowUp)
            ->schema([
                Hidden::make('id')
                    ->default(fn() => 'field_' . uniqid()),
                Hidden::make('type')
                    ->default('file'),
                TextInput::make('label')
                    ->label('Libellé')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_required')
                    ->label('Champ obligatoire')
                    ->default(false),
                TextInput::make('validation.max_size')
                    ->label('Taille maximale (Ko)')
                    ->numeric()
                    ->default(2048),
                TagsInput::make('validation.allowed_types')
                    ->label('Types de fichiers autorisés')
                    ->placeholder('pdf, jpg, png, doc')
                    ->columnSpanFull(),
                Toggle::make('multiple')
                    ->label('Autoriser plusieurs fichiers')
                    ->default(false),
            ])->columns(2);
    }

    private static function getUrlFieldBlock(): Builder\Block
    {
        return Builder\Block::make('url')
            ->label('URL')
            ->icon(Heroicon::Link)
            ->schema([
                Hidden::make('id')
                    ->default(fn() => 'field_' . uniqid()),
                Hidden::make('type')
                    ->default('url'),
                TextInput::make('label')
                    ->label('Libellé')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('placeholder')
                    ->label('Placeholder')
                    ->default('https://'),
                Toggle::make('is_required')
                    ->label('Champ obligatoire')
                    ->default(false),
            ])->columns(2);
    }

    private static function getSelectFieldBlockWithSections(): Builder\Block
    {
        return Builder\Block::make('select')
            ->label('Liste déroulante')
            ->icon('heroicon-m-chevron-down')
            ->schema([
                Hidden::make('id')
                    ->default(fn() => 'field_' . uniqid()),
                Hidden::make('type')
                    ->default('select'),

                Grid::make(2)
                    ->schema([
                        TextInput::make('label')
                            ->label('Libellé')
                            ->required(),

                        // ✅ AJOUT DU SUPPORT DES SECTIONS
                        TextInput::make('section')
                            ->label('Section')
                            ->placeholder('general')
                            ->helperText('Nom de la section pour regrouper les champs')
                            ->default('general'),
                    ]),

                Toggle::make('is_required')
                    ->label('Champ obligatoire')
                    ->default(false),

                Textarea::make('help_text')
                    ->label('Texte d\'aide')
                    ->rows(2),

                Repeater::make('options')
                    ->label('Options')
                    ->schema([
                        TextInput::make('value')
                            ->label('Valeur')
                            ->required(),
                        TextInput::make('label')
                            ->label('Libellé')
                            ->required(),
                    ])
                    ->defaultItems(3)
                    ->itemLabel(fn(array $state): ?string => $state['label'] ?? $state['value'] ?? null)
                    ->columnSpanFull(),
            ]);
    }
}
