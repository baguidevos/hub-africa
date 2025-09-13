<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

//Route::get('/saes/register', \App\Livewire\Auth\Register\SaeRegister::class)->name('saes.register');
//Route::get('/coachs/register', \App\Livewire\Auth\Register\CoachRegister::class)->name('coachs.register');
//Route::get('/entrepreneurs/register', \App\Livewire\Auth\Register\EntrepreneurRegister::class)->name('entrepreneurs.register');
//Route::get('/admin/register', \App\Livewire\Auth\Register\AdminRegister::class)->name('admin.register');
//Route::get('/partenaires/register', \App\Livewire\Auth\Register\SaeRegister::class)->name('partenaires.register');
Route::get('/entrepreneur/projet/{record}/view', \App\Livewire\Filament\Entrepreneur\ProjectView::class)->name('entrepreneur.projet-record.view');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
