<?php

namespace App\Filament\Sae\Resources\Forms\Schemas;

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
                            ->schema([
                                Section::make('Informations générales')
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Titre du formulaire')
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpanFull(),

                                        Textarea::make('description')
                                            ->label('Description')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Paramètres')
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Formulaire actif')
                                            ->default(true)
                                            ->helperText('Le formulaire peut être rempli par les utilisateurs'),

                                        Toggle::make('allow_multiple_responses')
                                            ->label('Autoriser plusieurs réponses')
                                            ->default(true)
                                            ->helperText('Un même utilisateur peut soumettre plusieurs fois'),

                                        Toggle::make('collect_email')
                                            ->label('Collecter l\'email')
                                            ->default(false)
                                            ->helperText('Demander l\'email du répondant'),

                                        Toggle::make('require_login')
                                            ->label('Authentification requise')
                                            ->default(false)
                                            ->helperText('Seuls les utilisateurs connectés peuvent répondre'),

                                        DateTimePicker::make('closes_at')
                                            ->label('Date de fermeture')
                                            ->helperText('Le formulaire sera automatiquement fermé à cette date'),
                                    ])->columns(2),
                            ]),

                        // =====================
                        // ONGLET CHAMPS (✅ JSON)
                        // =====================
                        Tabs\Tab::make('Champs')
                            ->schema([
                                Section::make('Construction du formulaire')
                                    ->description('Choisissez les champs pour créer votre formulaire')
                                    ->schema([
                                        // ✅ BUILDER POUR STOCKAGE JSON
                                        Builder::make('corps_formulaire')
                                            ->label('Définisser le corp du formulaire')
                                            ->addActionLabel('Ajouter une section')
                                            ->blockNumbers(false)
                                            ->blocks([
                                                Block::make('section')
                                                    ->label(function (?array $state): string {
                                                        if ($state === null) {
                                                            return 'Nouvelle section';
                                                        }

                                                        return $state['nom_section'] ?? 'Sans titre';
                                                    })
                                                    ->schema([
                                                        TextInput::make('nom_section')
                                                            ->label('Nom de la section')
                                                            ->live(onBlur: true)
                                                            ->required(),
                                                        Builder::make('fields_definition')
                                                            ->label('Définition des champs')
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
                                                            ->addActionLabel('Ajouter un champ')
                                                            ->columnSpanFull(),
                                                    ]),
                                            ]),
                                    ]),

                            ]),

                        // =====================
                        // ONGLET CONFIGURATION (✅ JSON)
                        // =====================
                        Tabs\Tab::make('Configuration')
                            ->schema([
                                Section::make('Messages et notifications')
                                    ->schema([
                                        Textarea::make('settings.confirmation_message')
                                            ->label('Message de confirmation')
                                            ->default('Merci pour votre réponse !')
                                            ->rows(2),

                                        TextInput::make('settings.redirect_url')
                                            ->label('URL de redirection')
                                            ->url()
                                            ->helperText('Rediriger vers cette URL après soumission'),

                                        Toggle::make('settings.send_notification')
                                            ->label('Envoyer une notification')
                                            ->default(false)
                                            ->reactive(),

                                        TextInput::make('settings.notification_email')
                                            ->label('Email de notification')
                                            ->email()
                                            ->visible(fn ($get) => $get('settings.send_notification'))
                                            ->required(fn ($get) => $get('settings.send_notification')),
                                    ])->columns(2),

                                Section::make('Limites et comportement')
                                    ->schema([
                                        Toggle::make('settings.limit_responses')
                                            ->label('Limiter le nombre de réponses')
                                            ->default(false)
                                            ->reactive(),

                                        TextInput::make('settings.max_responses')
                                            ->label('Nombre maximum de réponses')
                                            ->numeric()
                                            ->visible(fn ($get) => $get('settings.limit_responses'))
                                            ->required(fn ($get) => $get('settings.limit_responses')),

                                        Toggle::make('settings.progress_bar')
                                            ->label('Afficher la barre de progression')
                                            ->default(true),

                                        Toggle::make('settings.shuffle_questions')
                                            ->label('Mélanger l\'ordre des questions')
                                            ->default(false),

                                        Toggle::make('settings.auto_save')
                                            ->label('Sauvegarde automatique')
                                            ->default(false)
                                            ->helperText('Sauvegarder les réponses en cours de saisie'),
                                    ])->columns(2),
                            ]),

                        // =====================
                        // ONGLET APPARENCE (✅ JSON)
                        // =====================
                        Tabs\Tab::make('Apparence')
                            ->schema([
                                Section::make('Personnalisation visuelle')
                                    ->schema([
                                        ColorPicker::make('theme.primary_color')
                                            ->label('Couleur principale')
                                            ->default('#6366f1'),

                                        ColorPicker::make('theme.background_color')
                                            ->label('Couleur de fond')
                                            ->default('#ffffff'),

                                        ColorPicker::make('theme.text_color')
                                            ->label('Couleur du texte')
                                            ->default('#1f2937'),

                                        Select::make('theme.font_family')
                                            ->label('Police de caractères')
                                            ->options([
                                                'Inter' => 'Inter',
                                                'Roboto' => 'Roboto',
                                                'Open Sans' => 'Open Sans',
                                                'Lato' => 'Lato',
                                                'Poppins' => 'Poppins',
                                            ])
                                            ->default('Inter'),

                                        Select::make('theme.button_style')
                                            ->label('Style des boutons')
                                            ->options([
                                                'rounded' => 'Arrondis',
                                                'square' => 'Carrés',
                                                'pill' => 'Pilule',
                                            ])
                                            ->default('rounded'),

                                        Textarea::make('theme.custom_css')
                                            ->label('CSS personnalisé')
                                            ->rows(4)
                                            ->helperText('CSS personnalisé pour styliser le formulaire'),
                                    ])->columns(2),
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
            ->label('Champ texte')
            ->icon(Heroicon::Pencil)
            ->schema([
                Hidden::make('id')
                    ->default(fn () => 'field_'.uniqid()),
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
            ->label('Zone de texte')
            ->icon(Heroicon::DocumentText)
            ->schema([
                Hidden::make('id')
                    ->default(fn () => 'field_'.uniqid()),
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
            ->label('Email')
            ->icon(Heroicon::AtSymbol)
            ->schema([
                Hidden::make('id')
                    ->default(fn () => 'field_'.uniqid()),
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
            ->label('Nombre')
            ->icon(Heroicon::Hashtag)
            ->schema([
                Hidden::make('id')
                    ->default(fn () => 'field_'.uniqid()),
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
            ->label('Liste déroulante')
            ->icon(Heroicon::ChevronDown)
            ->schema([
                Hidden::make('id')
                    ->default(fn () => 'field_'.uniqid()),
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
                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? $state['value'] ?? null)
                    ->columnSpanFull(),
            ]);
    }

    private static function getRadioFieldBlock(): Builder\Block
    {
        return Builder\Block::make('radio')
            ->label('Boutons radio')
            ->icon(Heroicon::Radio)
            ->schema([
                Hidden::make('id')
                    ->default(fn () => 'field_'.uniqid()),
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
                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? $state['value'] ?? null)
                    ->columnSpanFull(),
            ]);
    }

    private static function getCheckboxFieldBlock(): Builder\Block
    {
        return Builder\Block::make('checkbox')
            ->label('Cases à cocher')
            ->icon(Heroicon::CheckBadge)
            ->schema([
                Hidden::make('id')
                    ->default(fn () => 'field_'.uniqid()),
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
                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? $state['value'] ?? null)
                    ->columnSpanFull(),
            ]);
    }

    private static function getDateFieldBlock(): Builder\Block
    {
        return Builder\Block::make('date')
            ->label('Date')
            ->icon(Heroicon::CalendarDays)
            ->schema([
                Hidden::make('id')
                    ->default(fn () => 'field_'.uniqid()),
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
            ->label('Heure')
            ->icon(Heroicon::Clock)
            ->schema([
                Hidden::make('id')
                    ->default(fn () => 'field_'.uniqid()),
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
            ->label('Fichier')
            ->icon(Heroicon::PaperClip)
            ->schema([
                Hidden::make('id')
                    ->default(fn () => 'field_'.uniqid()),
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
                    ->default(fn () => 'field_'.uniqid()),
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
                    ->default(fn () => 'field_'.uniqid()),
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
                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? $state['value'] ?? null)
                    ->columnSpanFull(),
            ]);
    }
}
