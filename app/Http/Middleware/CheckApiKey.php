<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = ApiKey::with('user')
            ->where('key', hash('sha256', (string) $request->header('x-api-key')))
            ->first();

        if (! $apiKey) {
            return response()->json(['message' => 'Clé API invalide'], 401);
        }

        Auth::setUser($apiKey->user);

        return $next($request);
    }
}
