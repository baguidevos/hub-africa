<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-2">
                <x-filament::icon icon="heroicon-o-bolt" class="h-5 w-5 text-primary-500" />
                <span>Actions Rapides - Accompagnement</span>
            </div>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-filament::button href="{{ \App\Filament\Sae\Resources\ProgrammeAccompagnements\ProgrammeAccompagnementResource::getUrl('index') }}"
                icon="heroicon-o-plus-circle" tag="a" color="primary" outlined>
                Lancer un Programme
            </x-filament::button>

            <x-filament::button href="{{ route('filament.saes.resources.demande-accompagnements.index') }}"
                icon="heroicon-o-clipboard-document-check" color="success" tag="a" outlined>
                Valider des Demandes
            </x-filament::button>

            <x-filament::button href="{{ route('filament.saes.resources.projets.index') }}"
                icon="heroicon-o-presentation-chart-line" color="info" tag="a" outlined>
                Suivre les Projets
            </x-filament::button>

            <x-filament::button href="{{ route('filament.saes.resources.users.index') }}" icon="heroicon-o-user-group"
                color="warning" tag="a" outlined>
                Gérer les Coachs
            </x-filament::button>
        </div>
    </x-filament::section>

    <style>
        .fi-section-header-heading {
            display: flex;
            align-items: center;
        }
    </style>
</x-filament-widgets::widget>