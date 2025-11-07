<x-filament-widgets::widget>
    <x-filament::section>
         <x-slot name="heading">
            Actions Rapides - Accompagnement
        </x-slot>

        <div class="flex gap-4">
            <x-filament::button
                href="{{ route('filament.admin.resources.programme-accompagnements.create') }}"
                icon="heroicon-o-plus-circle"
                tag="a"
            >
                Créer un Programme
            </x-filament::button>

            <x-filament::button
                href="{{ route('filament.admin.resources.demande-accompagnements.index') }}"
                icon="heroicon-o-clipboard-document-check"
                color="success"
                tag="a"
            >
                Valider des Demandes
            </x-filament::button>

            <x-filament::button
                href="{{ route('filament.admin.resources.accompagnement-actifs.index') }}"
                icon="heroicon-o-user-plus"
                color="info"
                tag="a"
            >
                Assigner un Coach
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
