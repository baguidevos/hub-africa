-- Active: 1767775211199@@127.0.0.1@3306
<!-- Card Projet Partenaire -->
{{-- <div class="max-w-md w-full rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700">
    <div class="relative">
        <img class="w-full h-48 object-cover" src="{{ $getRecord()?->afficheUrl ?? asset('placeholder.jpg') }}" alt="{{ $getRecord()->nom_du_projet }}">
        <div class="absolute top-0 right-0 p-3">
            <x-filament::badge color="primary" icon="heroicon-m-hashtag">
                ODD : {{ $getRecord()->odd }}
            </x-filament::badge>
        </div>
    </div>
    
    <div class="p-5">
        <div class="flex items-center gap-4 mb-4">
            <div class="relative group">
                <img class="size-14 rounded-xl object-cover ring-2 ring-primary-500/20 group-hover:ring-primary-500/40 transition-all shadow-sm" 
                     src="{{ $getRecord()?->logoUrl ?? asset('placeholder.jpg') }}" 
                     alt="{{ $getRecord()->nom_du_projet }}">
            </div>

            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-primary-600 dark:text-primary-400 uppercase tracking-wider mb-0.5">Projet</p>
                <h3 class="font-bold text-gray-900 dark:text-white truncate text-lg group-hover:text-primary-600 transition-colors">
                    {{ $getRecord()->nom_du_projet }}
                </h3>
            </div>
        </div>

        <div class="mb-5">
            <h4 class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2 flex items-center gap-1.5">
                <x-filament::icon icon="heroicon-m-identification" class="w-3.5 h-3.5" />
                Problématique
            </h4>
            <div class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed line-clamp-3 italic">
                {!! str($getRecord()?->problematique)->limit(120) !!}
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                    <x-filament::icon icon="heroicon-m-user" class="w-4 h-4 text-gray-500" />
                </div>
                <div>
                    <p class="text-[10px] text-gray-400 dark:text-gray-500 uppercase font-bold leading-none mb-1">Porteur</p>
                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                        {{ $getRecord()?->entrepreneur?->nom }} {{ $getRecord()?->entrepreneur?->prenom }}
                    </p>
                </div>
            </div>
            
            @if ($getRecord()?->etape_actuelle)
                <x-filament::badge color="gray" size="sm">
                    {{ $getRecord()->etape_actuelle }}
                </x-filament::badge>
            @endif
        </div>
    </div>
</div> --}}



<div class="rounded-2xl max-w-md w-full overflow-hidden">
    <!-- Header -->
    <div class="pb-5 flex items-center justify-between">
        <div>
            <h3 class="font-semibold text-gray-900 dark:text-white uppercase text-base mb-1 flex items-center gap-2">
                <x-filament::icon icon="heroicon-m-briefcase" class="w-4 h-4 text-gray-500" />
                <span>
                    {{ $getRecord()->nom_du_projet }}
                </span>f
            </h3>
            <p class="text-sm text-blue-600 dark:text-amber-500 flex items-center gap-2">
                <x-filament::icon icon="heroicon-m-user" class="w-4 h-4 text-gray-500" />
                <span>
                    {{ $getRecord()?->entrepreneur?->nom }}
                    {{ $getRecord()?->entrepreneur?->prenom }}
                </span>
            </p>
        </div>

    </div>

    <!-- Image -->
    <div class="">
        <img src="{{ $getRecord()?->afficheUrl ?? asset('placeholder.jpg') }}"
            alt="{{ $getRecord()->nom_du_projet }}_image" class="w-full h-64 object-cover rounded-2xl" />
    </div>

    <!-- Description -->
    <div class="pt-4">
        <p class="text-sm text-gray-300">
            {!! str($getRecord()?->problematique)->limit(320) !!}
        </p>
    </div>

    <!-- Footer -->
    <div class="flex items-center gap-1 text-gray-500 py-3">
        <x-filament::icon icon="heroicon-m-user" class="w-4 h-4 text-gray-500" />
        <span class="text-sm font-bold">SAE : {{ $getRecord()?->entrepreneur?->sae->nom_sae}}</span>
    </div>
    <div class="py-4 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <!-- Likes -->

            <!-- Days left -->
            <div class="flex items-center gap-1">
                <div class="w-5 h-5 bg-yellow-400 rounded-full flex items-center justify-center">
                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <span class="text-sm font-medium text-yellow-600">
                    @if ($getRecord()?->etape_actuelle)
                        <x-filament::badge color="gray" size="sm">
                            {{ $getRecord()->etape_actuelle }}
                        </x-filament::badge>
                    @endif
                </span>
            </div>
        </div>

        <!-- Avatars -->
        <div class="flex -space-x-2">
            ODD : 
            @foreach ($getRecord()?->odd ?? [] as $odd)
                <x-filament::badge color="primary" icon="heroicon-m-hashtag">
                    {{ $odd }}
                </x-filament::badge>
            @endforeach
        </div>
    </div>
</div>
