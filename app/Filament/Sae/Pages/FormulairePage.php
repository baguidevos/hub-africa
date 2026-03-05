<?php

namespace App\Filament\Sae\Pages;

use App\Filament\Sae\Resources\Forms\Schemas\FormForm;
use App\Models\Form;
use App\Models\Formulaire;
use BackedEnum;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class FormulairePage extends Page
{
    protected string $view = 'filament.pages.formulaire-page';
    protected static string|UnitEnum|null $navigationGroup = 'Appels a candidature';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentList;
    protected static ?string $navigationLabel = 'Formulaire';

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('preview')
                ->label('Prévisualiser le rendu')
                ->color('gray')
                ->icon(Heroicon::OutlinedEye)
                ->modalHeading('Aperçu du formulaire (Vue Candidat)')
                ->modalWidth('4xl')
                ->form(fn() => $this->getPreviewSchema())
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('Fermer'),

            \Filament\Actions\Action::make('save')
                ->label('Enregistrer modification')
                ->color('success')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->extraAttributes(['class' => 'font-bold'])
                ->action(fn() => $this->save()),
        ];
    }


    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        // return Auth::check() && Auth::user()->isResponsable();
        return false;
    }

    public function mount(): void
    {
        $this->form->fill($this->getRecord()?->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return FormForm::configure($schema)
            ->record($this->getRecord())
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $data['sae_id'] = Auth::user()->sae->id;
        $data['user_id'] = Auth::user()->id;

        // dd($data);

        $record = $this->getRecord();

        if (!$record) {
            $record = new Form();
        }

        $record->fill($data);
        $record->save();

        if ($record->wasRecentlyCreated) {
            $this->form->record($record)->saveRelationships();
        }

        Notification::make()
            ->success()
            ->title('Saved')
            ->send();
    }

    public function getRecord(): ?Form
    {
        // ds(Form::where('sae_id', Auth::user()->sae->id)->get(), Auth::user()->sae->id);
        return Form::query()
            ->firstWhere('sae_id', Auth::user()->sae->id);
    }

    protected function getPreviewSchema(): array
    {
        $record = $this->getRecord();
        if (!$record || !$record->corps_formulaire) {
            return [
                Placeholder::make('empty')
                    ->content('Aucun champ n\'a été défini pour le moment.')
            ];
        }

        $schema = [];

        foreach ($record->corps_formulaire as $section) {
            $fields = [];

            if (!isset($section['data']['fields_definition'])) {
                continue;
            }

            foreach ($section['data']['fields_definition'] as $field) {
                $type = $field['type'] ?? 'text';
                $data = $field['data'] ?? [];

                if (!isset($data['id'])) {
                    continue;
                }

                $fieldComponent = match ($type) {
                    'text' => TextInput::make($data['id'])
                        ->label($data['label'] ?? '')
                        ->placeholder($data['placeholder'] ?? '')
                        ->required($data['is_required'] ?? false)
                        ->minLength($data['validation']['min_length'] ?? null)
                        ->maxLength($data['validation']['max_length'] ?? null),

                    'textarea' => Textarea::make($data['id'])
                        ->label($data['label'] ?? '')
                        ->rows($data['rows'] ?? 3)
                        ->placeholder($data['placeholder'] ?? '')
                        ->required($data['is_required'] ?? false)
                        ->maxLength($data['validation']['max_length'] ?? null),

                    'email' => TextInput::make($data['id'])
                        ->email()
                        ->label($data['label'] ?? '')
                        ->placeholder($data['placeholder'] ?? '')
                        ->required($data['is_required'] ?? false),

                    'number' => TextInput::make($data['id'])
                        ->numeric()
                        ->label($data['label'] ?? '')
                        ->placeholder($data['placeholder'] ?? '')
                        ->required($data['is_required'] ?? false)
                        ->minValue($data['validation']['min'] ?? null)
                        ->maxValue($data['validation']['max'] ?? null)
                        ->step($data['validation']['step'] ?? 1),

                    'select' => Select::make($data['id'])
                        ->label($data['label'] ?? '')
                        ->native(false)
                        ->options(collect($data['options'] ?? [])->pluck('label', 'value'))
                        ->required($data['is_required'] ?? false),

                    'radio' => Radio::make($data['id'])
                        ->label($data['label'] ?? '')
                        ->options(collect($data['options'] ?? [])->pluck('label', 'value'))
                        ->required($data['is_required'] ?? false),

                    'checkbox' => CheckboxList::make($data['id'])
                        ->label($data['label'] ?? '')
                        ->options(collect($data['options'] ?? [])->pluck('label', 'value'))
                        ->required($data['is_required'] ?? false),

                    'date' => DatePicker::make($data['id'])
                        ->native(false)
                        ->label($data['label'] ?? '')
                        ->required($data['is_required'] ?? false),

                    'time' => TimePicker::make($data['id'])
                        ->native(false)
                        ->label($data['label'] ?? '')
                        ->required($data['is_required'] ?? false),

                    'file' => FileUpload::make($data['id'])
                        ->label($data['label'] ?? '')
                        ->multiple($data['multiple'] ?? false)
                        ->required($data['is_required'] ?? false),

                    'url' => TextInput::make($data['id'])
                        ->url()
                        ->label($data['label'] ?? '')
                        ->placeholder($data['placeholder'] ?? '')
                        ->required($data['is_required'] ?? false),

                    default => null,
                };

                if ($fieldComponent !== null) {
                    $fields[] = $fieldComponent;
                }
            }

            $schema[] = Section::make($section['data']['nom_section'] ?? 'Sans titre')
                ->collapsible()
                ->schema($fields)
                ->columnSpanFull();
        }

        return $schema;
    }
}
