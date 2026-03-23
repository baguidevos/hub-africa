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

                @if (!$statut_approbation)
                    <div class="mt-4 p-4 rounded-lg bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800">
                        <div class="flex items-center gap-3">
                            <x-heroicon-o-clock class="w-6 h-6 text-amber-600 dark:text-amber-400" />
                            <div>
                                <h3 class="text-sm font-semibold text-amber-900 dark:text-amber-100">
                                    Compte en attente d'approbation
                                </h3>
                                <p class="text-xs text-amber-700 dark:text-amber-300">
                                    Votre demande d'adhésion à la SAE <strong>{{ $requested_sae_nom ?? 'sélectionnée' }}</strong> est en cours d'examen. 
                                    Vous serez notifié dès que votre compte sera activé.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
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
    </x-filament::section>
</x-filament-widgets::widget>
