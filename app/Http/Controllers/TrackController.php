<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::orderBy('title')->get();

        return Inertia::render('Tracks/Index', [
            'tracks' => $tracks,
        ]);
    }

    public function create()
    {
        return Inertia::render('Tracks/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'display' => ['required', 'boolean'],
            'image' => ['required', 'image'],
            'music' => ['required', 'file', 'mimes:mp3,wav'],
        ]);

        $track = new Track;
        $track->uuid = 'trk-'.Str::uuid();
        $track->title = $request->title;
        $track->artist = $request->artist;
        $track->display = $request->display;
        $track->image = $request->image->store('tracks/images');
        $track->music = $request->music->store('tracks/musics');
        $track->save();

        return redirect()->route('tracks.index');
    }

    public function edit(Track $track)
    {
        return Inertia::render('Tracks/Edit', [
            'track' => $track,
        ]);
    }

    public function update(Request $request, Track $track)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['required', 'string', 'max:255'],
            'display' => ['required', 'boolean'],
        ]);

        $track->update([
            'title' => $request->title,
            'artist' => $request->artist,
            'display' => $request->display,
        ]);

        return redirect()->route('tracks.index');
    }

    public function destroy(Track $track)
    {
        $track->delete();

        return redirect()->route('tracks.index');
    }
}
