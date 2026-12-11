<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    public function index()
    {
        $apiKeys = ApiKey::where('user_id', Auth::id())->get();

        return Inertia::render('Dashboard', [
            'apiKeys' => $apiKeys,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $plainKey = Str::random(40);

        $apiKey = new ApiKey;
        $apiKey->uuid = 'key-'.Str::uuid();
        $apiKey->user_id = Auth::id();
        $apiKey->name = $request->name;
        $apiKey->key = hash('sha256', $plainKey);
        $apiKey->save();

        return redirect()->route('dashboard')->with('newKey', $plainKey);
    }

    public function edit(ApiKey $apiKey)
    {
        if ($apiKey->user_id !== Auth::id()) {
            abort(403);
        }

        return Inertia::render('ApiKeys/Edit', [
            'apiKey' => $apiKey,
        ]);
    }

    public function update(Request $request, ApiKey $apiKey)
    {
        if ($apiKey->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $apiKey->update([
            'name' => $request->name,
        ]);

        return redirect()->route('dashboard');
    }

    public function destroy(ApiKey $apiKey)
    {
        if ($apiKey->user_id !== Auth::id()) {
            abort(403);
        }

        $apiKey->delete();

        return redirect()->route('dashboard');
    }
}
