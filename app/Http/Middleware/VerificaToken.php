<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\v1\AccediController;
use App\Models\Utente;
use Illuminate\Contracts\Auth\Guard;

class VerificaToken
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('OPTIONS')) {
            return response()->json([], 200);
        }
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'data' => null,
                'message' => 'TOKEN_MANCANTE'
            ], 401);
        }

        $payload = AccediController::verificaToken($token);

        if (!$payload || !isset($payload->data->idUtente)) {
            return response()->json([
                'data' => null,
                'message' => 'TOKEN_NON_VALIDO'
            ], 401);
        }

        $utente = Utente::with('ruoli')->find($payload->data->idUtente);

        if (!$utente instanceof \App\Models\Utente) {
            return response()->json([
                'data' => null,
                'message' => 'UTENTE_NON_VALIDO'
            ], 401);
        }

        auth()->setUser($utente);

        return $next($request);
    }
}
