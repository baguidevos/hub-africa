
<div class="flex items-center space-x-5 border p-5 border rounded-lg cursor-pointer group border-neutral-800/50 dark:border-neutral-200/50
peer-disabled:border-neutral-800 dark:peer-disabled:text-neutral-100/30 peer-disabled:cursor-not-allowed peer-checked:bg-blue-200/50 peer-checked:border-blue-700 dark:peer-checked:text-white">
    <img class="w-16 h-auto" src="{{ asset('storage/' .  $sae->logoUrl ) }}" alt="{{ $sae->nom_sae }}">
    <div class="flex flex-col justify-start">
        <div class="w-full text-lg font-semibold">SAE : {{ $sae->nom_sae }}</div>
        <div class="w-full text-sm opacity-60">Université : {{ $sae->nom_universite }} </div>
    </div>
</div>
