<div class="mt-4 text-center">
    <x-filament::link icon="heroicon-m-user-group" tag="button" color="warning"
        x-on:click="$dispatch('open-modal', { id: 'auth-links-modal' })" size="sm">
        {{ __('Autre type de compte ?') }}
    </x-filament::link>

    <x-filament::modal id="auth-links-modal" width="md">
        <x-slot name="heading">
            {{ __('Choisir un type de compte') }}
        </x-slot>

        <x-slot name="description">
            {{ __('Sélectionnez le portail correspondant à votre profil.') }}
        </x-slot>

        <div class="grid grid-cols-1 gap-4">
            <x-filament::button href="/entrepreneur/login" tag="a" color="gray" icon="heroicon-o-rocket-launch"
                icon-alias="auth-links::entrepreneur">
                {{ __('Entrepreneur') }}
            </x-filament::button>

            <x-filament::button href="/saes/login" tag="a" color="gray" icon="heroicon-o-building-office-2"
                icon-alias="auth-links::sae">
                {{ __('Portail SAE') }}
            </x-filament::button>

            <x-filament::button href="/coachs/login" tag="a" color="gray" icon="heroicon-o-academic-cap"
                icon-alias="auth-links::coach">
                {{ __('Coach') }}
            </x-filament::button>

            <x-filament::button href="/partenaire/login" tag="a" color="gray" icon="heroicon-o-briefcase"
                icon-alias="auth-links::partenaire">
                {{ __('Partenaire') }}
            </x-filament::button>
        </div>
    </x-filament::modal>
</div>
