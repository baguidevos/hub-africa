<?php

use App\Http\Controllers\Api\EventController as ApiEventController;
use App\Http\Controllers\Api\ProjetController as ApiProjetController;
use App\Http\Controllers\Api\SaeController as ApiSaeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SaeController;
use App\Http\Controllers\SystemController;
use Illuminate\Support\Facades\Route;

// Web Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/landing', [PageController::class, 'landing'])->name('landing');
Route::get('/performances', [PageController::class, 'performances'])->name('performances');
Route::get('/account-type-selection', [PageController::class, 'accountTypeSelection'])->name('account.type.selection');

// Project Routes
Route::get('/projets', [ProjectController::class, 'index'])->name('all.projects');
Route::get('/projet/{id}', [ProjectController::class, 'show'])->name('projet.detail');

// SAE Routes
Route::get('/structures', [SaeController::class, 'index'])->name('all.structures');
Route::get('/sae/{id}', [SaeController::class, 'show'])->name('sae.detail');

// Article Routes
Route::get('/articles', [ArticleController::class, 'index'])->name('all.articles');
Route::get('/article/{slug}', [ArticleController::class, 'show'])->name('article.detail');

// Event Routes
Route::get('/all-events', [EventController::class, 'index'])->name('all.events');
Route::get('/event/{slug}', [EventController::class, 'show'])->name('event.detail');

// Programme Routes
Route::get('/programmes', [\App\Http\Controllers\ProgrammeController::class, 'index'])->name('all.programmes');
Route::get('/programme/{id}', [\App\Http\Controllers\ProgrammeController::class, 'show'])->name('programme.detail');
Route::post('/programme/{id}/candidature', [\App\Http\Controllers\ProgrammeController::class, 'submitCandidature'])->name('programme.candidature.store');

// Auth Related Routes (Simple redirection to components)
Route::get('/sae/login', [PageController::class, 'saeLogin'])->name('sae.login');
Route::get('/sae/register', [PageController::class, 'saeRegister'])->name('sae.register');
Route::get('/coach/login', [PageController::class, 'coachLogin'])->name('coach.login');
Route::get('/coach/register', [PageController::class, 'coachRegister'])->name('coach.register');

// API Routes for frontend data
Route::get('/api/projets', [ApiProjetController::class, 'index'])->name('api.projets');
Route::get('/api/projets/{id}', [ApiProjetController::class, 'show'])->name('api.projets.detail');

Route::get('/api/saes', [ApiSaeController::class, 'index'])->name('api.saes');
Route::get('/api/saes/{id}', [ApiSaeController::class, 'show'])->name('api.saes.detail');

Route::get('/api/events', [ApiEventController::class, 'index'])->name('api.events');
Route::get('/api/events/{id}', [ApiEventController::class, 'show'])->name('api.events.detail');
Route::post('/events/{evenement}/participants', [ParticipantController::class, 'store'])
    ->name('events.participants.store');

// System & Utility Routes
Route::get('/test-mail', [SystemController::class, 'testMail']);
Route::get('maintenance', [SystemController::class, 'maintenanceDown'])->name('maintenance');
Route::get('maintenance-up', [SystemController::class, 'maintenanceUp'])->name('maintenance-up');

Route::get('seed_admin', [SystemController::class, 'seedAdmin']);
Route::get('seed_admin_urbain', [SystemController::class, 'seedAdminUrbain']);

// Misc
Route::get('/entrepreneur/projet/{record}/view', \App\Livewire\Filament\Entrepreneur\ProjectView::class)->name('entrepreneur.projet-record.view');

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [PageController::class, 'dashboard'])->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
