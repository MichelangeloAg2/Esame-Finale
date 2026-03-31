<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Utente;
use App\Models\ContattoAuth;
use App\Models\ContattoSessione;
use App\Models\ContattoPassword;
use App\Helpers\AppHelper;

class AuthController extends Controller
{
    public function registrazione(Request $request)
    {
        // crea utente standard

        // VALIDAZIONE
        $request->validate([
            'email' => 'required|email|unique:utente,email',
            'password' => 'required|min:8',
            'codice_fiscale' => 'required|size:16|regex:/^[A-Z0-9]{16}$/|unique:utente,codice_fiscale',
        ]);

        //  CREA UTENTE
        $utente = Utente::create([
            'nome' => $request->nome,
            'cognome' => $request->cognome,
            'email' => $request->email,
            'password' => hash("sha512", $request->password),
            'codice_fiscale' => strtoupper($request->codice_fiscale),
            'indirizzo' => $request->indirizzo,
            'citta' => $request->citta,
            'cap' => $request->cap,
            'paese' => $request->paese,
            'ruolo' => 'user',
            'crediti' => 0,
            'abbonamento_attivo' => 0,
            'film_preferiti' => json_encode([]),
            'serie_preferiti' => json_encode([]),
        ]);

        // crea record ContattoAuth e ContattoPassword 
        $auth = ContattoAuth::create(['idUtente' => $utente->idUtente, 'user' => hash("sha512", trim($request->email))]);
        ContattoPassword::create(['idUtente' => $utente->idUtente, 'psw' => hash("sha512", trim($request->password)), 'sale' => hash("sha512", trim("Sale"))]);

        return AppHelper::rispostaCustom(['success' => true, 'utente' => $utente->id]);
    }

    public function login(Request $request)
    {
        // Usa AccediController::controlloPassword per validare
        $hashClient = hash("sha512", trim($request->password));
        return AccediController::loginUser($request->email, $hashClient);
    }

    public function logout(Request $request)
    {
        // elimina token sessione
        $token = $request->bearerToken();
        ContattoSessione::eliminaSessioneByToken($token);
        return AppHelper::rispostaCustom(['success' => true, 'message' => 'Logout effettuato']);
    }

    public function me(Request $request)
    {
        $token = $request->bearerToken();
        $payload = AccediController::verificaToken($token);
        $utente = \App\Models\Utente::find($payload->idUtente);
        return AppHelper::rispostaCustom($utente);
    }
}
