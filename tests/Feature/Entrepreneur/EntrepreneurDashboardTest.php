<?php

use App\Filament\Entrepreneur\Pages\EntrepreneurDashboard;
use App\Models\Entrepreneur;
use Filament\Facades\Filament;
use function Pest\Livewire\livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('entrepreneur'));
});

it('can render entrepreneur dashboard', function () {
    $entrepreneur = Entrepreneur::factory()->create();

    $this->actingAs($entrepreneur, 'entrepreneur')
        ->get(EntrepreneurDashboard::getUrl())
        ->assertSuccessful();
});

it('has the correct header widgets', function () {
    $dashboard = new EntrepreneurDashboard();

    expect($dashboard->getHeaderWidgets())
        ->toContain(\App\Filament\Entrepreneur\Widgets\EntrepreneurGreetingWidget::class)
        ->toContain(\App\Filament\Entrepreneur\Widgets\EntrepreneurStatsWidget::class)
        ->toContain(\App\Filament\Entrepreneur\Widgets\EntrepreneurCoachInfoWidget::class)
        ->toContain(\App\Filament\Entrepreneur\Widgets\EntrepreneurSaeInfoWidget::class);
});

it('has the correct subheading', function () {
    $dashboard = new EntrepreneurDashboard();

    expect($dashboard->getSubheading())
        ->toBe('Gérez vos projets et suivez votre accompagnement !');
});

it('redirects guest to login', function () {
    $this->get(EntrepreneurDashboard::getUrl())
        ->assertRedirect(Filament::getPanel('entrepreneur')->getLoginUrl());
});
