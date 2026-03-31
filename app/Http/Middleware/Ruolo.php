<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Utente;
use Illuminate\Http\Request;

class Ruolo
{
    public function handle($request, Closure $next, $ruolo)
    {
        if (!auth()->check()) {
            abort(401);
        }

        /** @var Utente $utente */
        $utente = auth()->user();

        if (!$utente || !$utente->haRuolo($ruolo)) {
            abort(403, 'RUOLO_NON_AUTORIZZATO');
        }

        return $next($request);
    }
}
