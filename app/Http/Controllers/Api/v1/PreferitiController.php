<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Preferito;
use App\Models\Utente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreferitiController extends Controller
{
    /**
     * Mostra tutti i preferiti dell’utente autenticato
     */
    public function index()
    {
        $user = Utente::find(Auth::id());
        if (!$user) {
            return response()->json(['errore' => 'Utente non trovato'], 404);
        }

        return response()->json($user->preferiti()->get());
    }

    /**
     * Aggiunge un preferito evitando duplicati
     */
    public function aggiungi(Request $request)
    {
        $validated = $request->validate([
            'film_id' => 'nullable|exists:films,id',
            'serie_id' => 'nullable|exists:series,id',
        ]);

        $user = Utente::find(Auth::id());
        if (!$user) {
            return response()->json(['errore' => 'Utente non trovato'], 404);
        }


        $esiste = $user->preferiti()
            ->where('film_id', $validated['film_id'] ?? null)
            ->where('serie_id', $validated['serie_id'] ?? null)
            ->first();

        if ($esiste) {
            return response()->json(['messaggio' => 'Già presente nei preferiti'], 400);
        }

        $preferito = $user->preferiti()->create($validated);

        return response()->json($preferito, 201);
    }

    /**
     * Rimuove un preferito
     */
    public function rimuovi($id)
    {
        $user = Utente::find(Auth::id());
        if (!$user) {
            return response()->json(['errore' => 'Utente non trovato'], 404);
        }

        $preferito = $user->preferiti()->findOrFail($id);
        $preferito->delete();

        return response()->json(['messaggio' => 'Rimosso dai preferiti']);
    }
}
