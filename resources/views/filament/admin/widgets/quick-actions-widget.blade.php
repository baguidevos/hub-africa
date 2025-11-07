<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Actions Rapides
        </x-slot>

        <div class="flex gap-4">
            <x-filament::button href="{{ route('filament.admin.resources.entrepreneurs.create') }}"
                icon="heroicon-o-user-plus" color="success" tag="a">
                Nouvel Entrepreneur
            </x-filament::button>

            <x-filament::button href="{{ route('filament.admin.resources.saes.create') }}"
                icon="heroicon-o-building-library" color="primary" tag="a">
                Nouveau SAE
            </x-filament::button>

            <x-filament::button href="#"
                icon="heroicon-o-calendar" color="info" tag="a">
                Nouvel Événement
            </x-filament::button>

            <x-filament::button href="{{ route('filament.admin.resources.demande-accompagnements.index') }}"
                icon="heroicon-o-check-circle" color="warning" tag="a">
                Traiter Demandes
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
