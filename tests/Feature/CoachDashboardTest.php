<?php

use App\Filament\Coachs\Pages\CoachDashboard;
use App\Models\User;
use function Pest\Livewire\livewire;

it('can render the coach dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(CoachDashboard::getUrl())
        ->assertSuccessful();
});

it('displays the correct subheading', function () {
    $user = User::factory()->create();

    livewire(CoachDashboard::class)
        ->actingAs($user)
        ->assertSee('Gérez vos projets et suivez votre accompagnement');
});

it('has the correct header widgets', function () {
    $dashboard = new CoachDashboard();

    expect($dashboard->getHeaderWidgets())
        ->toContain(\App\Filament\Coachs\Widgets\CoachGreetingWidget::class)
        ->toContain(\App\Filament\Coachs\Widgets\CoachStatsWidget::class)
        ->toContain(\App\Filament\Coachs\Widgets\CoachProjectsBySectorChart::class)
        ->toContain(\App\Filament\Coachs\Widgets\CoachEntrepreneursTableWidget::class);
});

it('defines the correct column layout', function () {
    $dashboard = new CoachDashboard();

    expect($dashboard->getColumns())
        ->toBe(['md' => 2, 'xl' => 4]);
});