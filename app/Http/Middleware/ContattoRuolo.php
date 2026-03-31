<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContattoRuolo
{
    public function handle(Request $request, Closure $next, ...$ruoliRichiesti)
    {
        $utente = Auth::user();

        if (!$utente) {
            abort(401, 'Utente non autenticato');
        }

        // Se hai ancora il ruolo "base" nella tabella utente
        if (in_array($utente->ruolo, $ruoliRichiesti)) {
            return $next($request);
        }

        // Controllo ruoli pivot
        $ruoliUtente = $utente->ruoli->pluck('nome')->toArray();

        foreach ($ruoliRichiesti as $ruolo) {
            if (in_array($ruolo, $ruoliUtente)) {
                return $next($request);
            }
        }

        abort(403, 'Ruolo non autorizzato');
    }
}
