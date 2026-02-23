<div class="flex flex-col items-start justify-center">
    <span>
        <p>{{ auth()->guard('entrepreneur')->user()?->nom }}</p>
        <p>
            <b>Entrepreneur</b>
        </p>
    </span>
</div>
