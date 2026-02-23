<div class="flex flex-col items-start justify-center">
    <span>
        <p>{{ auth()->guard('admin')->user()->nom }}</p>
        <p>
            <b>{{ auth()->guard('admin')->user()->role ?? 'Admin' }}</b>
        </p>
    </span>
</div>
