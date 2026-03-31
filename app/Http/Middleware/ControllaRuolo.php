<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class ControllaRuolo
{
    public function handle(Request $request, Closure $next, ...$ruoli)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
        } catch (\Exception $e) {
            return response()->json(['errore' => 'Token non valido o scaduto.'], 401);
        }

        if (!$user || !in_array($user->ruolo, $ruoli)) {
            return response()->json(['errore' => 'Accesso negato. Ruolo non autorizzato.'], 403);
        }

        return $next($request);
    }
}
