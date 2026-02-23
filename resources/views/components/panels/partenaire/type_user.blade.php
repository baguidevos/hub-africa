<div class="flex flex-col items-start justify-center">
    <span>
        <p>{{ auth()->guard('partenaire')->user()?->nom }}</p>
        <p>
            <b>Partenaire</b>
        </p>
    </span>
</div>
