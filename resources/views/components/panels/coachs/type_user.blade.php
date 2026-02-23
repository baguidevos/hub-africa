<div class="flex flex-col items-start justify-center">
    <span>
        <p>{{ auth()->user()?->name }}</p>
        <p>
            <b>{{ auth()->user()?->typeUser?->libelle ?? '' }}</b>
        </p>
    </span>
</div>
