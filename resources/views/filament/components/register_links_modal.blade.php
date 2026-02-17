<div class="mt-4 text-center">
    <x-filament::link icon="heroicon-m-user-group" tag="button" color="warning"
        x-on:click="$dispatch('open-modal', { id: 'register-links-modal' })" size="sm">
        {{ __('Autre type d\'inscription ?') }}
    </x-filament::link>

    <x-filament::modal id="register-links-modal" width="md">
        <x-slot name="heading">
            {{ __('Choisir un type d\'inscription') }}
        </x-slot>

        <x-slot name="description">
            {{ __('Sélectionnez le formulaire d\'inscription correspondant à votre profil.') }}
        </x-slot>

        <div class="grid grid-cols-1 gap-4">
            <x-filament::button href="/entrepreneur/register" tag="a" color="gray"
                icon="heroicon-o-rocket-launch" icon-alias="auth-links::entrepreneur">
                {{ __('Entrepreneur') }} ({{ __('Inscription') }})
            </x-filament::button>

            <x-filament::button href="/saes/register" tag="a" color="gray" icon="heroicon-o-building-office-2"
                icon-alias="auth-links::sae">
                {{ __('Portail SAE') }} ({{ __('Inscription') }})
            </x-filament::button>

            <x-filament::button href="/coachs/register" tag="a" color="gray" icon="heroicon-o-academic-cap"
                icon-alias="auth-links::coach">
                {{ __('Coach') }} ({{ __('Inscription') }})
            </x-filament::button>

            <x-filament::button href="/partenaire/register" tag="a" color="gray" icon="heroicon-o-briefcase"
                icon-alias="auth-links::partenaire">
                {{ __('Partenaire') }} ({{ __('Inscription') }})
            </x-filament::button>
        </div>
    </x-filament::modal>
</div>
