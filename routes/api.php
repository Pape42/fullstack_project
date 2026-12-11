<?php

use App\Http\Middleware\CheckApiKey;
use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/playlists', function () {
    return Playlist::where('user_id', Auth::id())->with('tracks')->get();
})->middleware(CheckApiKey::class);
