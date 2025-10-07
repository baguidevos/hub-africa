@php
    $projet =$record->load('entrepreneur');
    $entrepreneur = $projet->entrepreneur;
@endphp

{{-- Vue principale avec les 3 tabs --}}
<div x-data="{ activeTab: 'projet' }" class="space-y-6">

    {{-- En-tête de la page --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                @if($projet->logo)
                    <img src="{{ Storage::url($projet->logo) }}" alt="Logo" class="w-16 h-16 rounded-lg object-cover">
                @else
                    <div class="w-16 h-16 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                        <x-heroicon-o-building-office class="w-8 h-8 text-gray-400"/>
                    </div>
                @endif
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ $projet->nom_du_projet ?? 'Nom du projet' }}
                    </h1>
                    <p class="text-gray-600 dark:text-gray-300">{{ $projet->domaine_projet }}</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                    {{ $projet->etape_actuelle }}
                </span>
            </div>
        </div>
    </div>

    {{-- Tabs Filament --}}
    <x-filament::tabs>
        <x-filament::tabs.item
            @click="activeTab = 'projet'"
            :alpine-active="'activeTab === \'projet\''"
            icon="heroicon-o-briefcase">
            Projet
        </x-filament::tabs.item>

        <x-filament::tabs.item
            @click="activeTab = 'entrepreneur'"
            :alpine-active="'activeTab === \'entrepreneur\''"
            icon="heroicon-o-user">
            Entrepreneur
        </x-filament::tabs.item>

{{--        <x-filament::tabs.item--}}
{{--            @click="activeTab = 'demande'"--}}
{{--            :alpine-active="'activeTab === \'demande\''"--}}
{{--            icon="heroicon-o-document-text">--}}
{{--            Demande--}}
{{--        </x-filament::tabs.item>--}}
    </x-filament::tabs>

    {{-- Contenu du tab Projet --}}
{{--    <div x-show="activeTab === 'projet'" x-transition>--}}
{{--        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-4">--}}

{{--            --}}{{-- Carte Présentation --}}
{{--            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">--}}
{{--                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">--}}
{{--                    <x-heroicon-o-light-bulb class="w-5 h-5 text-yellow-500"/>--}}
{{--                    Vision et Problématique--}}
{{--                </h3>--}}
{{--                <div class="space-y-4">--}}
{{--                    <div>--}}
{{--                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">Problématique</h4>--}}
{{--                        <p class="text-gray-600 dark:text-gray-300">{{ $projet->problematique }}</p>--}}
{{--                    </div>--}}
{{--                    <div>--}}
{{--                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">Présentation du produit/service</h4>--}}
{{--                        <p class="text-gray-600 dark:text-gray-300">{{ $projet->presentation_produit_service }}</p>--}}
{{--                    </div>--}}
{{--                    <div>--}}
{{--                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">Proposition de valeur</h4>--}}
{{--                        <p class="text-gray-600 dark:text-gray-300 font-medium text-green-700 dark:text-green-300">--}}
{{--                            {{ $projet->proposition_valeur }}--}}
{{--                        </p>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            --}}{{-- Carte Business Model --}}
{{--            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">--}}
{{--                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">--}}
{{--                    <x-heroicon-o-users class="w-5 h-5 text-blue-500"/>--}}
{{--                    Modèle d'Affaires--}}
{{--                </h3>--}}
{{--                <div class="space-y-4">--}}
{{--                    <div>--}}
{{--                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">Segments clients</h4>--}}
{{--                        <p class="text-gray-600 dark:text-gray-300">{{ $projet->segments_clients }}</p>--}}
{{--                    </div>--}}
{{--                    <div>--}}
{{--                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">ODD</h4>--}}
{{--                        <span class="inline-flex items-center px-2 py-1 rounded text-sm bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">--}}
{{--                            {{ $projet->odd }}--}}
{{--                        </span>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            --}}{{-- Carte Financement --}}
{{--            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">--}}
{{--                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">--}}
{{--                    <x-heroicon-o-currency-euro class="w-5 h-5 text-green-500"/>--}}
{{--                    Financement--}}
{{--                </h3>--}}
{{--                <div class="space-y-4">--}}
{{--                    <div class="flex items-center gap-2">--}}
{{--                        <span class="font-medium">Levée de fonds :</span>--}}
{{--                        @if($projet->a_leve_des_fonds)--}}
{{--                            <span class="inline-flex items-center px-2 py-1 rounded text-sm bg-green-100 text-green-800">--}}
{{--                                <x-heroicon-s-check class="w-4 h-4 mr-1"/>--}}
{{--                                Oui--}}
{{--                            </span>--}}
{{--                        @else--}}
{{--                            <span class="inline-flex items-center px-2 py-1 rounded text-sm bg-gray-100 text-gray-800">--}}
{{--                                <x-heroicon-s-x-mark class="w-4 h-4 mr-1"/>--}}
{{--                                Non--}}
{{--                            </span>--}}
{{--                        @endif--}}
{{--                    </div>--}}

{{--                    @if($projet->a_leve_des_fonds)--}}
{{--                        <div class="grid grid-cols-2 gap-4">--}}
{{--                            <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded">--}}
{{--                                <p class="text-sm text-gray-600 dark:text-gray-300">Montant levé</p>--}}
{{--                                <p class="text-lg font-semibold text-green-600">--}}
{{--                                    {{ number_format($projet->montant_levee_fonds, 0, ',', ' ') }} €--}}
{{--                                </p>--}}
{{--                            </div>--}}
{{--                            @if($projet->montant_investi)--}}
{{--                                <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded">--}}
{{--                                    <p class="text-sm text-gray-600 dark:text-gray-300">Montant investi</p>--}}
{{--                                    <p class="text-lg font-semibold text-blue-600">--}}
{{--                                        {{ number_format($projet->montant_investi, 0, ',', ' ') }} €--}}
{{--                                    </p>--}}
{{--                                </div>--}}
{{--                            @endif--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            --}}{{-- Carte État d'avancement --}}
{{--            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">--}}
{{--                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">--}}
{{--                    <x-heroicon-o-chart-bar class="w-5 h-5 text-purple-500"/>--}}
{{--                    État d'Avancement--}}
{{--                </h3>--}}
{{--                <div class="space-y-4">--}}
{{--                    <div>--}}
{{--                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">Réalisations</h4>--}}
{{--                        <p class="text-gray-600 dark:text-gray-300">{{ $projet->ce_que_vous_avez_realise }}</p>--}}
{{--                    </div>--}}
{{--                    <div>--}}
{{--                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">Prochaines étapes</h4>--}}
{{--                        <p class="text-gray-600 dark:text-gray-300">{{ $projet->prochaines_etapes }}</p>--}}
{{--                    </div>--}}
{{--                    @if($projet->blocages)--}}
{{--                        <div>--}}
{{--                            <h4 class="font-medium text-gray-900 dark:text-white mb-2 text-red-600">Blocages</h4>--}}
{{--                            <p class="text-gray-600 dark:text-gray-300">{{ $projet->blocages }}</p>--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            </div>--}}

{{--        </div>--}}

{{--        --}}{{-- Carte Pitch (pleine largeur) --}}
{{--        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900 dark:to-indigo-900 rounded-lg shadow p-6">--}}
{{--            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">--}}
{{--                <x-heroicon-o-megaphone class="w-5 h-5 text-indigo-500"/>--}}
{{--                Pitch du Projet--}}
{{--            </h3>--}}
{{--            <div class="space-y-4">--}}
{{--                @if($projet->resume_projet)--}}
{{--                    <div>--}}
{{--                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">Résumé</h4>--}}
{{--                        <p class="text-gray-700 dark:text-gray-200">{{ $projet->resume_projet }}</p>--}}
{{--                    </div>--}}
{{--                @endif--}}
{{--                <div>--}}
{{--                    <h4 class="font-medium text-gray-900 dark:text-white mb-2">Pitch</h4>--}}
{{--                    <p class="text-gray-700 dark:text-gray-200 text-lg leading-relaxed">--}}
{{--                        {{ $projet->pitch_projet }}--}}
{{--                    </p>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    --}}{{-- Contenu du tab Entrepreneur --}}
{{--    <div x-show="activeTab === 'entrepreneur'" x-transition x-cloak>--}}
{{--        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">--}}

{{--            --}}{{-- Carte Profil --}}
{{--            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">--}}
{{--                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">--}}
{{--                    <x-heroicon-o-user-circle class="w-5 h-5 text-blue-500"/>--}}
{{--                    Profil Personnel--}}
{{--                </h3>--}}
{{--                <div class="space-y-4">--}}
{{--                    <div class="flex items-center gap-4">--}}
{{--                        <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full flex items-center justify-center">--}}
{{--                            <span class="text-white font-semibold text-xl">--}}
{{--                                {{ substr($entrepreneur->prenom, 0, 1) . substr($entrepreneur->nom, 0, 1) }}--}}
{{--                            </span>--}}
{{--                        </div>--}}
{{--                        <div>--}}
{{--                            <h4 class="font-semibold text-gray-900 dark:text-white">--}}
{{--                                {{ $entrepreneur->prenom }} {{ $entrepreneur->nom }}--}}
{{--                            </h4>--}}
{{--                            <p class="text-gray-600 dark:text-gray-300">{{ $entrepreneur->profession }}</p>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="grid grid-cols-2 gap-4">--}}
{{--                        <div>--}}
{{--                            <p class="text-sm text-gray-500">Email</p>--}}
{{--                            <p class="font-medium">{{ $entrepreneur->email }}</p>--}}
{{--                        </div>--}}
{{--                        <div>--}}
{{--                            <p class="text-sm text-gray-500">Téléphone</p>--}}
{{--                            <p class="font-medium">{{ $entrepreneur->telephone }}</p>--}}
{{--                        </div>--}}
{{--                        <div>--}}
{{--                            <p class="text-sm text-gray-500">Genre</p>--}}
{{--                            <p class="font-medium">{{ $entrepreneur->genre }}</p>--}}
{{--                        </div>--}}
{{--                        <div>--}}
{{--                            <p class="text-sm text-gray-500">Nationalité</p>--}}
{{--                            <p class="font-medium">{{ $entrepreneur->nationalite }}</p>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div>--}}
{{--                        <p class="text-sm text-gray-500 mb-1">Adresse</p>--}}
{{--                        <p class="font-medium">{{ $entrepreneur->adresse }}, {{ $entrepreneur->pays_residence }}</p>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            --}}{{-- Carte Parcours Professionnel --}}
{{--            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">--}}
{{--                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">--}}
{{--                    <x-heroicon-o-briefcase class="w-5 h-5 text-green-500"/>--}}
{{--                    Parcours Professionnel--}}
{{--                </h3>--}}
{{--                <div class="space-y-4">--}}
{{--                    <div class="grid grid-cols-2 gap-4">--}}
{{--                        <div>--}}
{{--                            <p class="text-sm text-gray-500">Profession</p>--}}
{{--                            <p class="font-medium">{{ $entrepreneur->profession }}</p>--}}
{{--                        </div>--}}
{{--                        <div>--}}
{{--                            <p class="text-sm text-gray-500">Statut</p>--}}
{{--                            <span class="inline-flex items-center px-2 py-1 rounded text-sm bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">--}}
{{--                                {{ $entrepreneur->statut_professionnel }}--}}
{{--                            </span>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="grid grid-cols-2 gap-4">--}}
{{--                        <div>--}}
{{--                            <p class="text-sm text-gray-500">Niveau d'étude</p>--}}
{{--                            <p class="font-medium">{{ $entrepreneur->niveau_etude }}</p>--}}
{{--                        </div>--}}
{{--                        <div>--}}
{{--                            <p class="text-sm text-gray-500">Domaine d'étude</p>--}}
{{--                            <p class="font-medium">{{ $entrepreneur->domaine_etude }}</p>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            --}}{{-- Carte Développement Personnel --}}
{{--            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">--}}
{{--                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">--}}
{{--                    <x-heroicon-o-heart class="w-5 h-5 text-red-500"/>--}}
{{--                    Développement Personnel--}}
{{--                </h3>--}}
{{--                <div class="space-y-4">--}}
{{--                    @if($entrepreneur->passions)--}}
{{--                        <div>--}}
{{--                            <h4 class="font-medium text-gray-900 dark:text-white mb-2">Passions</h4>--}}
{{--                            <p class="text-gray-600 dark:text-gray-300">{{ $entrepreneur->passions }}</p>--}}
{{--                        </div>--}}
{{--                    @endif--}}

{{--                    @if($entrepreneur->realisations_personnelles)--}}
{{--                        <div>--}}
{{--                            <h4 class="font-medium text-gray-900 dark:text-white mb-2">Réalisations personnelles</h4>--}}
{{--                            <p class="text-gray-600 dark:text-gray-300">{{ $entrepreneur->realisations_personnelles }}</p>--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            </div>--}}

{{--            --}}{{-- Carte Vision et Motivation --}}
{{--            <div class="bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900 dark:to-pink-900 rounded-lg shadow p-6">--}}
{{--                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">--}}
{{--                    <x-heroicon-o-fire class="w-5 h-5 text-orange-500"/>--}}
{{--                    Vision et Motivation--}}
{{--                </h3>--}}
{{--                <div class="space-y-4">--}}
{{--                    @if($entrepreneur->motivation_projet)--}}
{{--                        <div>--}}
{{--                            <h4 class="font-medium text-gray-900 dark:text-white mb-2">Motivation pour ce projet</h4>--}}
{{--                            <p class="text-gray-700 dark:text-gray-200 text-base leading-relaxed">--}}
{{--                                {{ $entrepreneur->motivation_projet }}--}}
{{--                            </p>--}}
{{--                        </div>--}}
{{--                    @endif--}}

{{--                    @if($entrepreneur->plus_grande_faiblesse)--}}
{{--                        <div>--}}
{{--                            <h4 class="font-medium text-gray-900 dark:text-white mb-2">Point d'amélioration</h4>--}}
{{--                            <p class="text-gray-700 dark:text-gray-200 text-base leading-relaxed">--}}
{{--                                {{ $entrepreneur->plus_grande_faiblesse }}--}}
{{--                            </p>--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                </div>--}}
{{--            </div>--}}

{{--        </div>--}}
{{--    </div>--}}

{{--    --}}{{-- Contenu du tab Demande --}}
{{--    <div x-show="activeTab === 'demande'" x-transition x-cloak>--}}
{{--        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">--}}
{{--            <div class="text-center py-12">--}}
{{--                <x-heroicon-o-document-text class="w-16 h-16 text-gray-400 mx-auto mb-4"/>--}}
{{--                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">--}}
{{--                    Section Demande--}}
{{--                </h3>--}}
{{--                <p class="text-gray-600 dark:text-gray-300">--}}
{{--                    Cette section sera développée pour afficher les informations de la demande.--}}
{{--                </p>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}


    {{-- Contenu du tab Projet --}}
    <div x-show="activeTab === 'projet'" x-transition>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-4">

            {{-- Carte Présentation --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-light-bulb class="w-5 h-5 text-yellow-500"/>
                    Vision et Problématique
                </h3>
                <div class="space-y-4">
                    <div class="[&>ol]:list-decimal  [&>ul]:list-disc [&>ol]:list-inside">
                        <h4 class="font-medium text-gray-500  dark:text-gray-300 mb-2">Problématique</h4>
                        <p class="text-gray-600 dark:text-gray-300">{!! $projet->problematique     !!}</p>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Présentation du produit/service</h4>
                        <p class="text-gray-600 dark:text-gray-300">{!! $projet->presentation_produit_service !!}</p>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Proposition de valeur</h4>
                        <p class="text-gray-600 dark:text-gray-300 font-medium text-green-700 dark:text-green-300">
                            {!! $projet->proposition_valeur !!}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Carte Business Model --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-users class="w-5 h-5 text-blue-500"/>
                    Modèle d'Affaires
                </h3>
                <div class="space-y-4">
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Segments clients</h4>
                        <p class="text-gray-600 dark:text-gray-300">{!! $projet->segments_clients !!}</p>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">ODD</h4>
                        <span class="inline-flex items-center px-2 py-1 rounded text-sm bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                            {{ $projet->odd }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Carte Financement --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-currency-euro class="w-5 h-5 text-green-500"/>
                    Financement
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="font-medium">Levée de fonds :</span>
                        @if($projet->a_leve_des_fonds)
                            <span class="inline-flex items-center px-2 py-1 rounded text-sm bg-green-100 text-green-800">
                                <x-heroicon-s-check class="w-4 h-4 mr-1"/>
                                Oui
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 rounded text-sm bg-gray-100 text-gray-800">
                                <x-heroicon-s-x-mark class="w-4 h-4 mr-1"/>
                                Non
                            </span>
                        @endif
                    </div>

                    @if($projet->a_leve_des_fonds)
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded">
                                <p class="text-sm text-gray-600 dark:text-gray-300">Montant levé</p>
                                <p class="text-lg font-semibold text-green-600">
                                    {{ number_format($projet->montant_levee_fonds, 0, ',', ' ') }} FCFA
                                </p>
                            </div>
                            @if($projet->montant_investi)
                                <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded">
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Montant investi</p>
                                    <p class="text-lg font-semibold text-blue-600">
                                        {{ number_format($projet->montant_investi, 0, ',', ' ') }} FCFA
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Carte État d'avancement --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-4">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-chart-bar class="w-5 h-5 text-purple-500"/>
                    État d'Avancement
                </h3>
                <div class="space-y-4">
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Réalisations</h4>
                        <p class="text-gray-600 dark:text-gray-300">{!! $projet->ce_que_vous_avez_realise !!}</p>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Prochaines étapes</h4>
                        <p class="text-gray-600 dark:text-gray-300">{!! $projet->prochaines_etapes !!}</p>
                    </div>
                    @if($projet->blocages)
                        <div>
                            <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2 text-red-600">Blocages</h4>
                            <p class="text-gray-600 dark:text-gray-300">{!! $projet->blocages !!}</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- Carte Pitch (pleine largeur) --}}
        <div class="space-y-4 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900 dark:to-indigo-900 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <x-heroicon-o-megaphone class="w-5 h-5 text-indigo-500"/>
                Pitch du Projet
            </h3>
            <div class="space-y-4">
                @if($projet->resume_projet)
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Résumé</h4>
                        <p class="text-gray-700 dark:text-gray-200">{!! $projet->resume_projet !!}</p>
                    </div>
                @endif
                <div>
                    <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Pitch</h4>
                    <p class="text-gray-700 dark:text-gray-200 text-lg leading-relaxed">
                        {!! $projet->pitch_projet !!}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Contenu du tab Entrepreneur --}}
    <div x-show="activeTab === 'entrepreneur'" x-transition x-cloak>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Carte Profil --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-user-circle class="w-5 h-5 text-blue-500"/>
                    Profil Personnel
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold text-xl">
                                {{ substr($entrepreneur->prenom, 0, 1) . substr($entrepreneur->nom, 0, 1) }}
                            </span>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-400  dark:text-gray-600">
                                {{ $entrepreneur->prenom }} {{ $entrepreneur->nom }}
                            </h4>
                            <p class="text-gray-600 dark:text-gray-300">{{ $entrepreneur->profession }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Email</p>
                            <p class="font-medium">{{ $entrepreneur->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Téléphone</p>
                            <p class="font-medium">{{ $entrepreneur->telephone }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Genre</p>
                            <p class="font-medium">{{ $entrepreneur->genre }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Nationalité</p>
                            <p class="font-medium">{{ $entrepreneur->nationalite }}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Adresse</p>
                        <p class="font-medium">{{ $entrepreneur->adresse }}, {{ $entrepreneur->pays_residence }}</p>
                    </div>
                </div>
            </div>

            {{-- Carte Parcours Professionnel --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-briefcase class="w-5 h-5 text-green-500"/>
                    Parcours Professionnel
                </h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Profession</p>
                            <p class="font-medium">{{ $entrepreneur->profession }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Statut</p>
                            <span class="inline-flex items-center px-2 py-1 rounded text-sm bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                                {{ $entrepreneur->statut_professionnel }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Niveau d'étude</p>
                            <p class="font-medium">{{ $entrepreneur->niveau_etude }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Domaine d'étude</p>
                            <p class="font-medium">{{ $entrepreneur->domaine_etude }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Carte Développement Personnel --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-heart class="w-5 h-5 text-red-500"/>
                    Développement Personnel
                </h3>
                <div class="space-y-4">
                    @if($entrepreneur->passions)
                        <div>
                            <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Passions</h4>
                            <p class="text-gray-600 dark:text-gray-300">{!! $entrepreneur->passions !!}</p>
                        </div>
                    @endif

                    @if($entrepreneur->realisations_personnelles)
                        <div>
                            <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Réalisations personnelles</h4>
                            <p class="text-gray-600 dark:text-gray-300">{!! $entrepreneur->realisations_personnelles !!}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Carte Vision et Motivation --}}
            <div class="bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900 dark:to-pink-900 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-fire class="w-5 h-5 text-orange-500"/>
                    Vision et Motivation
                </h3>
                <div class="space-y-4">
                    @if($entrepreneur->motivation_projet)
                        <div>
                            <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Motivation pour ce projet</h4>
                            <p class="text-gray-700 dark:text-gray-200 text-base leading-relaxed">
                            {!! $entrepreneur->motivation_projet !!}
                        </div>
                    @endif

                    @if($entrepreneur->plus_grande_faiblesse)
                        <div>
                            <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Point d'amélioration</h4>
                            <p class="text-gray-700 dark:text-gray-200 text-base leading-relaxed">
                                {!! $entrepreneur->plus_grande_faiblesse !!}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- Contenu du tab Demande --}}
    <div x-show="activeTab === 'demande'" x-transition x-cloak>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="text-center py-12">
                {{--                <x-heroicon-o-document-text class="w-16 h-16 text-gray-400 mx-auto mb-4"/>--}}
                <h3 class="text-lg font-semibold text-gray-400  dark:text-gray-600 mb-2">
                    Demande
                </h3>
                <p class="text-gray-600 dark:text-gray-300">
                    {{--                    Cette section sera développée pour afficher les informations de la demande.--}}
                </p>
            </div>
        </div>
    </div>

</div>
