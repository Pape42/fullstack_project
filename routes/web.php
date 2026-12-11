<?php

use App\Http\Controllers\ApiKeyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\TrackController;
use App\Http\Middleware\Admin;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [ApiKeyController::class, 'index'])->name('dashboard');
    Route::post('/api-keys', [ApiKeyController::class, 'store'])->name('api-keys.store');
    Route::get('/api-keys/{apiKey:uuid}/edit', [ApiKeyController::class, 'edit'])->name('api-keys.edit');
    Route::put('/api-keys/{apiKey:uuid}', [ApiKeyController::class, 'update'])->name('api-keys.update');
    Route::delete('/api-keys/{apiKey:uuid}', [ApiKeyController::class, 'destroy'])->name('api-keys.destroy');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/tracks', [TrackController::class, 'index'])->name('tracks.index');

Route::middleware(['auth', Admin::class])->group(function () {
    Route::get('/tracks/create', [TrackController::class, 'create'])->name('tracks.create');
    Route::post('/tracks', [TrackController::class, 'store'])->name('tracks.store');
    Route::get('/tracks/{track:uuid}/edit', [TrackController::class, 'edit'])->name('tracks.edit');
    Route::put('/tracks/{track:uuid}', [TrackController::class, 'update'])->name('tracks.update');
    Route::delete('/tracks/{track:uuid}', [TrackController::class, 'destroy'])->name('tracks.destroy');
});

Route::middleware('auth')->group(function () {
    Route::resource('playlists', PlaylistController::class)
        ->except(['show'])
        ->scoped(['playlist' => 'slug']);
});
