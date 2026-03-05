<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center gap-4">
            <div class="flex-1">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $greeting }}, {{ $prenom }} {{ $nom }} !
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Bienvenue sur votre espace entrepreneur HUB-AFRICA
                </p>
            </div>

            <div class="flex flex-col items-center gap-4">
                <div class="text-6xl">
                    👋
                </div>
                <form action="{{ filament()->getLogoutUrl() }}" method="post" class="fi-account-widget-logout-form">
                    @csrf

                    <x-filament::button color="gray" :icon="\Filament\Support\Icons\Heroicon::ArrowLeftEndOnRectangle" :icon-alias="\Filament\View\PanelsIconAlias::WIDGETS_ACCOUNT_LOGOUT_BUTTON" labeled-from="sm"
                        tag="button" type="submit">
                        {{ __('filament-panels::widgets/account-widget.actions.logout.label') }}
                    </x-filament::button>
                </form>

            </div>
        </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
