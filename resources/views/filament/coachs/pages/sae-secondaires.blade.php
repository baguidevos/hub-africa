<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-y-8">
        @livewire(\App\Filament\Coachs\Widgets\MySecondarySaesTableWidget::class)
    </div>

    <div class="mt-10">
        <span class="text-xl font-semibold mb-4 block">La listes des auxquelles vous pouvez demander à rejoindre des coachs</span>
        @livewire(\App\Filament\Coachs\Widgets\AvailableSaesTableWidget::class)
    </div>
</x-filament-panels::page>
