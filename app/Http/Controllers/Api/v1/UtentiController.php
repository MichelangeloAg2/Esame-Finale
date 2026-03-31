<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Utente;
use Illuminate\Validation\Rule;
use App\Http\Resources\v1\UtenteResource;

class UtentiController extends Controller
{
    /**
     * Mostra tutti gli utenti.
     */
    public function index()
    {
        return UtenteResource::collection(Utente::all());
    }

    /**
     * Crea un nuovo utente.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'nullable|string|max:40',
            'cognome' => 'required|string|max:40',
            'sesso' => 'nullable|integer|in:0,1,2',
            'email' => 'required|string|email|max:100|unique:utenti,email',
            'password' => 'required|string|min:6|confirmed',
            'ruolo' => ['required', Rule::in(['admin', 'user', 'guest'])],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $utente = Utente::create($validated);

        return response()->json([
            'messaggio' => 'Utente creato con successo',
            'utente' => new UtenteResource($utente),
        ], 201);
    }

    /**
     * Mostra un singolo utente per ID.
     */
    public function show($id)
    {
        $utente = Utente::find($id);

        if (!$utente) {
            return response()->json(['errore' => 'Utente non trovato'], 404);
        }

        return new UtenteResource($utente);
    }

    /**
     * Aggiorna un utente.
     */
    public function update(Request $request, $id)
    {
        $utente = Utente::find($id);

        if (!$utente) {
            return response()->json(['errore' => 'Utente non trovato'], 404);
        }

        $validated = $request->validate([
            'nome' => 'nullable|string|max:40',
            'cognome' => 'nullable|string|max:40',
            'sesso' => 'nullable|integer|in:0,1,2',
            'email' => ['nullable', 'email', 'max:100', Rule::unique('utenti')->ignore($utente->idUtente, 'idUtente')],
            'password' => 'nullable|string|min:6',
            'ruolo' => ['nullable', Rule::in(['admin', 'user', 'guest'])],
            'crediti' => 'nullable|numeric|min:0',
            'abbonamento_attivo' => 'nullable|boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $utente->update($validated);

        return response()->json([
            'messaggio' => 'Utente aggiornato con successo',
            'utente' => new UtenteResource($utente),
        ]);
    }

    /**
     * Elimina (soft delete) un utente.
     */
    public function destroy($id)
    {
        $utente = Utente::find($id);

        if (!$utente) {
            return response()->json(['errore' => 'Utente non trovato'], 404);
        }

        $utente->delete();

        return response()->json(['messaggio' => 'Utente eliminato con successo']);
    }

    /**
     * Ripristina un utente eliminato (opzionale).
     */
    public function restore($id)
    {
        $utente = Utente::withTrashed()->find($id);

        if (!$utente) {
            return response()->json(['errore' => 'Utente non trovato'], 404);
        }

        $utente->restore();

        return response()->json(['messaggio' => 'Utente ripristinato con successo']);
    }
}
