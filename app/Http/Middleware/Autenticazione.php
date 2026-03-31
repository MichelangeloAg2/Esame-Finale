<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Api\v1\AccediController;
use App\Models\Utente;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Autenticazione
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        //$token = $_SERVER['HTTO_AUTHORIZATION'];
        //$token = trim(str_replace("Bearer", "", $token));
        $token = $_SERVER['PHP_AUTH_DIGEST_PW'];
        // print_r($token);
        //token = $request->bearerToken();
        $payload = AccediController::verificaToken($token);
        if ($payload != null) {
            $utente = Utente::where("idUtente", $payload->data->idUtente)->firstOrFail();
            if ($utente->idUtenteStato == 1) {
                //print_r($contatto->ruoli->pluck('nome')->toArray());
                Auth::login($utente);
                $request->contattiRuoli = $utente->ruoli->pluck('nome')->toArray();
                return $next($request);
            } else {
                abort(403, 'TK-2');
            }
        } else {
            abort(403, 'TK-1');
        }
    }
}
