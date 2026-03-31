<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\v1\AccediController;
use App\Models\Utente;

class ControlloAbbonamento
{

    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['errore' => 'Non autenticato'], 401);
        }

        $payload = AccediController::verificaToken($token);

        if (!$payload || !isset($payload->data->idUtente)) {
            return response()->json(['errore' => 'Token non valido'], 401);
        }

        $user = Utente::find($payload->data->idUtente);

        if (!$user) {
            return response()->json(['errore' => 'Utente non trovato'], 401);
        }

        if ($user->ruolo === 'admin') {
            return $next($request);
        }

        if (empty($user->abbonamento_attivo) || !$user->abbonamento_attivo) {
            return response()->json(['message' => 'Abbonamento non attivo'], 403);
        }

        return $next($request);
    }
}
