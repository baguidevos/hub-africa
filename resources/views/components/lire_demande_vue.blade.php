@php
    // Eager load toutes les relations nécessaires pour éviter N+1 queries
    $demande = $record->load(['entrepreneur.projet', 'notation.demandeAccompagnement']);
    $entrepreneur = $demande->entrepreneur;
    $projet = $entrepreneur?->projet;
    $notation = $demande->notation;

    // Vérification critique : l'entrepreneur doit avoir un projet
    if (!$projet) {
        // Afficher un message d'erreur ou rediriger
        abort(404, 'Projet introuvable pour cet entrepreneur');
    }

    //dd($demande, $entrepreneur, $projet);

@endphp

{{-- Vue principale avec les 3 tabs --}}
<div x-data="{ activeTab: 'projet' }" class="space-y-6">

    {{-- En-tête de la page --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                @if ($projet->logo)
                    <img src="{{ Storage::url($projet->logo) }}" alt="Logo" class="w-16 h-16 rounded-lg object-cover">
                @else
                    <div class="w-16 h-16 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                        <x-heroicon-o-building-office class="w-8 h-8 text-gray-400" />
                    </div>
                @endif
                <div>
                    <h1 class="text-2xl font-bold dark:text-white">
                        {{ $projet->nom_du_projet ?? 'Nom du projet' }}
                    </h1>
                    <p class="text-gray-600 dark:text-gray-300">{{ $projet->domaine_projet ?? 'Domaine non spécifié' }}
                    </p>
                </div>
            </div>
            <div class="text-right">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                    {{ $projet->etape_actuelle ?? 'En cours' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Tabs Filament --}}
    <x-filament::tabs>
        <x-filament::tabs.item @click="activeTab = 'projet'" :alpine-active="'activeTab === \'projet\''"
            icon="heroicon-o-briefcase">
            Projet
        </x-filament::tabs.item>

        <x-filament::tabs.item @click="activeTab = 'entrepreneur'" :alpine-active="'activeTab === \'entrepreneur\''"
            icon="heroicon-o-user">
            Entrepreneur
        </x-filament::tabs.item>

        <x-filament::tabs.item @click="activeTab = 'demande'" :alpine-active="'activeTab === \'demande\''"
            icon="heroicon-o-document-text">
            Demande
        </x-filament::tabs.item>
        <x-filament::tabs.item @click="activeTab = 'notation'" :alpine-active="'activeTab === \'notation\''"
            icon="heroicon-o-document-text">
            Notation
        </x-filament::tabs.item>
    </x-filament::tabs>

    {{-- Contenu du tab Projet --}}
    <div x-show="activeTab === 'projet'" x-transition>
        <div
            class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-4 [&>ol]:list-decimal  [&>ul]:list-disc [&>ol>li]:pl-8 [&>ul>li]:pl-8">

            {{-- Carte Présentation --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-light-bulb class="w-5 h-5 text-yellow-500" />
                    Vision et Problématique
                </h3>
                <div class="space-y-4">
                    <div>
                        <h4 class="font-medium text-gray-500  dark:text-gray-300 mb-2">Problématique</h4>
                        @if(filled($projet->problematique))
                            <p class="text-gray-600 dark:text-gray-300">{!! $projet->problematique !!}</p>
                        @else
                            <p class="text-gray-500 italic">Non renseigné</p>
                        @endif
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Présentation du produit/service
                        </h4>
                        @if(filled($projet->presentation_produit_service))
                            <p class="text-gray-600 dark:text-gray-300">{!! $projet->presentation_produit_service !!}</p>
                        @else
                            <p class="text-gray-500 italic">Non renseigné</p>
                        @endif
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Proposition de valeur</h4>
                        @if(filled($projet->proposition_valeur))
                            <p class="text-gray-600 dark:text-gray-300 font-medium text-green-700 dark:text-green-300">
                                {!! $projet->proposition_valeur !!}
                            </p>
                        @else
                            <p class="text-gray-500 italic">Non renseigné</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Carte Business Model --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-users class="w-5 h-5 text-blue-500" />
                    Modèle d'Affaires
                </h3>
                <div class="space-y-4">
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Segments clients</h4>
                        @if(filled($projet->segments_clients))
                            <p class="text-gray-600 dark:text-gray-300">{!! $projet->segments_clients !!}</p>
                        @else
                            <p class="text-gray-500 italic">Non renseigné</p>
                        @endif
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">ODD</h4>
                        @if(is_array($projet->odd) && count($projet->odd) > 0)
                            <div class="flex flex-wrap gap-1">
                                @foreach ($projet->odd as $odd)
                                    <span class="inline-flex items-center px-2 py-1 rounded text-sm bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        {{ $odd }}
                                    </span>
                                @endforeach
                            </div>
                        @elseif(!is_array($projet->odd) && filled($projet->odd))
                            <span
                                class="inline-flex items-center px-2 py-1 rounded text-sm bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                {{ $projet->odd }}
                            </span>
                        @else
                            <span class="text-gray-500 italic">Non renseigné</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Carte Financement --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-currency-euro class="w-5 h-5 text-green-500" />
                    Financement
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="font-medium">Levée de fonds :</span>
                        @if ($projet->a_leve_des_fonds)
                            <span class="inline-flex items-center px-2 py-1 rounded text-sm bg-green-100 text-green-800">
                                <x-heroicon-s-check class="w-4 h-4 mr-1" />
                                Oui
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 rounded text-sm bg-gray-100 text-gray-800">
                                <x-heroicon-s-x-mark class="w-4 h-4 mr-1" />
                                Non
                            </span>
                        @endif
                    </div>

                    @if ($projet->a_leve_des_fonds && $projet->montant_levee_fonds)
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded">
                                <p class="text-sm text-gray-600 dark:text-gray-300">Montant levé</p>
                                <p class="text-lg font-semibold text-green-600">
                                    {{ number_format($projet->montant_levee_fonds ?? 0, 0, ',', ' ') }} FCFA
                                </p>
                            </div>
                            @if ($projet->montant_investi)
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
                    <x-heroicon-o-chart-bar class="w-5 h-5 text-purple-500" />
                    État d'Avancement
                </h3>
                <div class="space-y-4">
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Réalisations</h4>
                        @if(filled($projet->ce_que_vous_avez_realise))
                            <p class="text-gray-600 dark:text-gray-300">{!! $projet->ce_que_vous_avez_realise !!}</p>
                        @else
                            <p class="text-gray-500 italic">Non renseigné</p>
                        @endif
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Prochaines étapes</h4>
                        @if(filled($projet->prochaines_etapes))
                            <p class="text-gray-600 dark:text-gray-300">{!! $projet->prochaines_etapes !!}</p>
                        @else
                            <p class="text-gray-500 italic">Non renseigné</p>
                        @endif
                    </div>
                    @if (filled($projet->blocages))
                        <div>
                            <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2 text-red-600">Blocages</h4>
                            <p class="text-gray-600 dark:text-gray-300">{!! $projet->blocages !!}</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- Carte Pitch (pleine largeur) --}}
        <div
            class="space-y-4 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900 dark:to-indigo-900 rounded-lg shadow p-6 [&>ol]:list-decimal  [&>ul]:list-disc [&>ol>li]:pl-8 [&>ul>li]:pl-8">
            <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <x-heroicon-o-megaphone class="w-5 h-5 text-indigo-500" />
                Pitch du Projet
            </h3>
            <div class="space-y-4">
                @if (filled($projet->resume_projet))
                    <div>
                        <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Résumé</h4>
                        <p class="text-gray-700 dark:text-gray-200">{!! $projet->resume_projet !!}</p>
                    </div>
                @endif
                <div>
                    <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Pitch</h4>
                    @if(filled($projet->pitch_projet))
                        <p class="text-gray-700 dark:text-gray-200 text-lg leading-relaxed">
                            {!! $projet->pitch_projet !!}
                        </p>
                    @else
                        <p class="text-gray-500 italic">Non renseigné</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Contenu du tab Entrepreneur --}}
    <div x-show="activeTab === 'entrepreneur'" x-transition x-cloak>
        <div
            class="grid grid-cols-1 lg:grid-cols-2 gap-6 [&>ol]:list-decimal  [&>ul]:list-disc [&>ol>li]:pl-8 [&>ul>li]:pl-8">

            {{-- Carte Profil --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-user-circle class="w-5 h-5 text-blue-500" />
                    Profil Personnel
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-16 h-16 bg-gradient-to-r from-blue-400 to-purple-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold text-xl">
                                {{ substr($entrepreneur->prenom ?? 'P', 0, 1) . substr($entrepreneur->nom ?? 'N', 0, 1) }}
                            </span>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-400  dark:text-gray-600">
                                {{ $entrepreneur->prenom ?? 'Prénom' }} {{ $entrepreneur->nom ?? 'Nom' }}
                            </h4>
                            <p class="text-gray-600 dark:text-gray-300">
                                {{ $entrepreneur->profession ?? 'Profession non renseignée' }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Email</p>
                            <p class="font-medium">{{ $entrepreneur->email ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Téléphone</p>
                            <p class="font-medium">{{ $entrepreneur->telephone ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Genre</p>
                            <p class="font-medium">{{ $entrepreneur->genre ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Nationalité</p>
                            <p class="font-medium">{{ $entrepreneur->nationalite ?? '—' }}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Adresse</p>
                        <p class="font-medium">{{ $entrepreneur->adresse ?? '—' }},
                            {{ $entrepreneur->pays_residence ?? '—' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Carte Parcours Professionnel --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-briefcase class="w-5 h-5 text-green-500" />
                    Parcours Professionnel
                </h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Profession</p>
                            <p class="font-medium">{{ $entrepreneur->profession ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Statut</p>
                            @if(filled($entrepreneur->statut_professionnel))
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded text-sm bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                                    {{ $entrepreneur->statut_professionnel }}
                                </span>
                            @else
                                <span class="text-gray-500 italic">—</span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Niveau d'étude</p>
                            <p class="font-medium">{{ $entrepreneur->niveau_etude ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Domaine d'étude</p>
                            <p class="font-medium">{{ $entrepreneur->domaine_etude ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Carte Développement Personnel --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-heart class="w-5 h-5 text-red-500" />
                    Développement Personnel
                </h3>
                <div class="space-y-4">
                    @if (filled($entrepreneur->passions))
                        <div>
                            <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Passions</h4>
                            <p class="text-gray-600 dark:text-gray-300">{!! $entrepreneur->passions !!}</p>
                        </div>
                    @else
                        <p class="text-gray-500 italic">Non renseigné</p>
                    @endif

                    @if (filled($entrepreneur->realisations_personnelles))
                        <div>
                            <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Réalisations personnelles
                            </h4>
                            <p class="text-gray-600 dark:text-gray-300">{!! $entrepreneur->realisations_personnelles !!}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Carte Vision et Motivation --}}
            <div
                class="bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900 dark:to-pink-900 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <x-heroicon-o-fire class="w-5 h-5 text-orange-500" />
                    Vision et Motivation
                </h3>
                <div class="space-y-4">
                    @if (filled($entrepreneur->motivation_projet))
                        <div>
                            <h4 class="font-medium text-gray-400  dark:text-gray-600 mb-2">Motivation pour ce projet
                            </h4>
                            <p class="text-gray-700 dark:text-gray-200 text-base leading-relaxed">
                                {!! $entrepreneur->motivation_projet !!}
                            </p>
                        </div>
                    @else
                        <p class="text-gray-500 italic">Non renseigné</p>
                    @endif

                    @if (filled($entrepreneur->plus_grande_faiblesse))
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
        <div
            class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 [&>ol]:list-decimal  [&>ul]:list-disc [&>ol>li]:pl-8 [&>ul>li]:pl-8">
            <div class="text-center py-12">
                {{-- <x-heroicon-o-document-text class="w-16 h-16 text-gray-400 mx-auto mb-4" /> --}}
                <h3 class="text-lg font-semibold text-gray-400  dark:text-gray-600 mb-2">
                    Demande
                </h3>
                <p class="text-gray-600 dark:text-gray-300">
                    {{-- Cette section sera développée pour afficher les informations de la demande. --}}
                    {!! $demande?->commentaire !!}
                </p>
            </div>
        </div>
    </div>
    {{-- Contenu du tab Notation --}}
    <div x-show="activeTab === 'notation'" x-transition x-cloak>
        <div
            class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 [&>ol]:list-decimal  [&>ul]:list-disc [&>ol>li]:pl-8 [&>ul>li]:pl-8">
            @if($notation)
                <!-- resources/views/notations/show.blade.php -->
                <div class="max-w-3xl mx-auto rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold">
                            Évaluation d'accompagnement
                        </h2>
                        <span class="text-xs text-gray-500">
                            <x-filament::badge color="info" size="lg">
                                ID Demande: {{ optional($notation->demandeAccompagnement)->id ?? '—' }}
                            </x-filament::badge>
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="text-xs font-semibold tracking-wide text-gray-500 uppercase mb-2">Score</div>
                            <div class="mt-1">
                                <span
                                    class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-sm font-medium text-gray-800">
                                    {{ $notation->score ?? '—' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="mb-4">
                            <x-filament::section>
                                <x-slot name="heading">
                                    FeedBack
                                </x-slot>

                                <x-slot name="description">
                                    Feedback du responsable sur le projet
                                </x-slot>

                                @if (filled($notation->feedback))
                                    {!! $notation->feedback !!}
                                @else
                                    <p class="text-gray-500 italic">—</p>
                                @endif

                            </x-filament::section>
                        </div>
                    </div>

                    <div class="mt-6">
                        <x-filament::section>
                            <x-slot name="heading">
                                Observations
                            </x-slot>

                            <x-slot name="description">
                                Observation de responsable de la structure
                            </x-slot>

                            {{ filled($notation->observations) ? $notation->observations : '—' }}

                        </x-filament::section>
                    </div>

                    <div class="mt-6">
                        <x-filament::section>
                            <x-slot name="heading">
                                Actions correctives
                            </x-slot>

                            <x-slot name="description">
                                Les actions a entreprendre pour améliorer son projet
                            </x-slot>

                            @if (filled($notation->actions_correctives))
                                {!! $notation->actions_correctives !!}
                            @else
                                <p class="text-gray-500 italic">—</p>
                            @endif

                        </x-filament::section>
                    </div>
                </div>
            @else
                {{-- Message quand il n'y a pas de notation --}}
                <div class="text-center py-12">
                    <x-heroicon-o-document-text class="w-16 h-16 text-gray-400 mx-auto mb-4"/>
                    <h3 class="text-lg font-semibold text-gray-600 dark:text-gray-400 mb-2">
                        Aucune notation disponible
                    </h3>
                    <p class="text-gray-500 dark:text-gray-500">
                        Cette demande n'a pas encore été évaluée par un responsable.
                    </p>
                </div>
            @endif

        </div>
    </div>

</div>