<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PlaylistController extends Controller
{
    public function index()
    {
        $playlists = Playlist::where('user_id', Auth::id())
            ->with('tracks')
            ->withCount('tracks')
            ->get();

        return Inertia::render('Playlists/Index', [
            'playlists' => $playlists,
        ]);
    }

    public function create()
    {
        $tracks = Track::orderBy('title')->get();

        return Inertia::render('Playlists/Create', [
            'tracks' => $tracks,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'tracks' => ['required', 'array'],
            'tracks.*' => ['required', 'integer', 'exists:tracks,id'],
        ]);

        $playlist = new Playlist;
        $playlist->slug = Str::slug($request->title.' '.Str::random(6));
        $playlist->user_id = Auth::id();
        $playlist->title = $request->title;
        $playlist->save();

        $playlist->tracks()->attach($request->tracks);

        return redirect()->route('playlists.index');
    }

    public function edit(Playlist $playlist)
    {
        if ($playlist->user_id !== Auth::id()) {
            abort(403);
        }

        $playlist->load('tracks');
        $tracks = Track::orderBy('title')->get();

        return Inertia::render('Playlists/Edit', [
            'playlist' => $playlist,
            'tracks' => $tracks,
        ]);
    }

    public function update(Request $request, Playlist $playlist)
    {
        if ($playlist->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'tracks' => ['required', 'array'],
            'tracks.*' => ['required', 'integer', 'exists:tracks,id'],
        ]);

        $playlist->update([
            'title' => $request->title,
        ]);

        $playlist->tracks()->sync($request->tracks);

        return redirect()->route('playlists.index');
    }

    public function destroy(Playlist $playlist)
    {
        if ($playlist->user_id !== Auth::id()) {
            abort(403);
        }

        $playlist->delete();

        return redirect()->route('playlists.index');
    }
}
