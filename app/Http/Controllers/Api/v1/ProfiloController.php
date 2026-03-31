<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Utente;

class ProfiloController extends Controller
{
    /**
     * Mostra il profilo dell’utente autenticato
     */
    public function mostra()
    {
        try {
            $utente = auth()->user();
            /** @var \App\Models\Utente $utente  */
        } catch (\Exception $e) {
            return response()->json([
                'data' => null,
                'message' => 'Token non valido o mancante'
            ], 401);
        }

        return response()->json([
            'data' => [
                'idUtente' => $utente->idUtente,
                'nome' => $utente->nome,
                'cognome' => $utente->cognome,
                'email' => $utente->email,
                'telefono' => $utente->telefono ?? '',
                'indirizzo' => $utente->indirizzo ?? '',
                'citta' => $utente->citta ?? '',
                'cap' => $utente->cap ?? '',
                'paese' => $utente->paese ?? '',
                'ruolo' => $utente->ruolo,
                'crediti' => $utente->crediti
            ]
        ]);
    }

    /**
     * Aggiorna i dati dell’utente autenticato
     */
    public function aggiornaProfilo(Request $request)
    {
        try {
            $utente = auth()->user();
            /** @var \App\Models\Utente $utente  */
        } catch (\Exception $e) {
            return response()->json(['errore' => 'Token non valido o mancante'], 401);
        }

        $validated = $request->validate([
            'nome' => 'sometimes|string|max:255',
            'cognome' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:utente,email,' . $utente->idUtente . ',idUtente',
            'password' => 'sometimes|string|min:6',
            'telefono' => 'sometimes|string|max:50',
            'indirizzo' => 'sometimes|string|max:255',
            'citta' => 'sometimes|string|max:100',
            'cap' => 'sometimes|string|max:10',
            'paese' => 'sometimes|string|max:100',
            'password' => 'sometimes|string|min:6'
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        }

        $utente->fill($validated);
        $utente->save();

        return response()->json([
            'messaggio' => 'Profilo aggiornato',
            'utente' => [
                'idUtente' => $utente->idUtente,
                'nome' => $utente->nome,
                'cognome' => $utente->cognome,
                'email' => $utente->email,
                'telefono' => $utente->telefono,
                'indirizzo' => $utente->indirizzo,
                'citta' => $utente->citta,
                'cap' => $utente->cap,
                'paese' => $utente->paese,
                'ruolo' => $utente->ruolo,
                'crediti' => $utente->crediti
            ]
        ]);
    }

    /**
     * Lista utenti – Admin
     */
    public function listaUtenti()
    {
        $utente = auth()->user();
        /** @var \App\Models\Utente $utente  */
        if ($utente->ruolo !== 'admin') {
            return response()->json(['errore' => 'Accesso negato'], 403);
        }

        $utenti = Utente::with(['indirizzi', 'pagamenti'])->get();

        return response()->json($utenti->map(function ($u) {
            return [
                'idUtente' => $u->idUtente,
                'nome' => $u->nome,
                'cognome' => $u->cognome,
                'email' => $u->email,
                'ruolo' => $u->ruolo,
                'crediti' => $u->crediti,
                'indirizzi' => $u->indirizzi,
                'pagamenti' => $u->pagamenti
            ];
        }));
    }

    /**
     * Mostra un utente per ID – Admin
     */
    public function mostraUtente($id)
    {
        $utente = auth()->user();
        /** @var \App\Models\Utente $utente  */
        if ($utente->ruolo !== 'admin') {
            return response()->json(['errore' => 'Accesso negato'], 403);
        }

        $utente = Utente::with(['indirizzi', 'pagamenti'])->findOrFail($id);

        return response()->json([
            'idUtente' => $utente->idUtente,
            'nome' => $utente->nome,
            'cognome' => $utente->cognome,
            'email' => $utente->email,
            'ruolo' => $utente->ruolo,
            'telefono' => $utente->telefono ?? '',
            'indirizzo' => $utente->indirizzo ?? '',
            'citta' => $utente->citta ?? '',
            'cap' => $utente->cap ?? '',
            'paese' => $utente->paese ?? '',
            'crediti' => $utente->crediti,
            'indirizzi' => $utente->indirizzi,
            'pagamenti' => $utente->pagamenti
        ]);
    }

    /**
     * Aggiorna un utente – Admin
     */
    public function aggiornaUtente(Request $request, $id)
    {
        $utente = auth()->user();
        /** @var \App\Models\Utente $utente  */
        if ($utente->ruolo !== 'admin') {
            return response()->json(['errore' => 'Accesso negato'], 403);
        }

        $utente = Utente::findOrFail($id);

        $validated = $request->validate([
            'nome' => 'sometimes|string|max:255',
            'cognome' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:utente,email,' . $utente->idUtente . ',idUtente',
            'crediti' => 'sometimes|integer|min:0',
            'ruolo' => 'sometimes|in:admin,user,guest',
        ]);

        $utente->fill($validated);
        $utente->save();

        return response()->json([
            'messaggio' => 'Utente aggiornato con successo',
            'utente' => [
                'idUtente' => $utente->idUtente,
                'nome' => $utente->nome,
                'cognome' => $utente->cognome,
                'email' => $utente->email,
                'ruolo' => $utente->ruolo,
                'crediti' => $utente->crediti
            ]
        ]);
    }

    /**
     * Elimina un utente – Admin
     */
    public function eliminaUtente($id)
    {
        $utente = auth()->user();
        /** @var \App\Models\Utente $utente  */
        if ($utente->ruolo !== 'admin') {
            return response()->json(['errore' => 'Accesso negato'], 403);
        }

        $utente = Utente::findOrFail($id);
        $utente->delete();

        return response()->json(['messaggio' => 'Utente eliminato correttamente']);
    }

    /**
     * Cambia ruolo – Admin
     */
    public function cambiaRuolo(Request $request, $id)
    {
        $utente = auth()->user();
        /** @var \App\Models\Utente $utente  */
        if ($utente->ruolo !== 'admin') {
            return response()->json(['errore' => 'Accesso non autorizzato'], 403);
        }

        $validated = $request->validate([
            'ruolo' => 'required|in:admin,user,guest'
        ]);

        $utente = Utente::findOrFail($id);
        $utente->ruolo = $validated['ruolo'];
        $utente->save();

        return response()->json([
            'messaggio' => 'Ruolo aggiornato con successo',
            'utente' => [
                'idUtente' => $utente->idUtente,
                'nome' => $utente->nome,
                'cognome' => $utente->cognome,
                'email' => $utente->email,
                'ruolo' => $utente->ruolo,
                'crediti' => $utente->crediti
            ]
        ]);
    }
}
