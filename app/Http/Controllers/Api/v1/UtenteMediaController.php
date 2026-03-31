<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Utente;
use App\Models\Film;
use App\Models\Serie;
use App\Models\Episodio;
use App\Models\Visualizzazione;

class UtenteMediaController extends Controller
{
    /**
     * Recupera sempre l'istanza Eloquent dell'utente autenticato
     */
    private function getUserModel()
    {
        $user = Auth::user();

        if (!$user instanceof Utente) {
            $user = Utente::find(Auth::id());
        }

        return $user;
    }

    /**
     * Aggiungi un contenuto ai preferiti
     */
    public function aggiungiPreferito(Request $request)
    {
        $user = $this->getUserModel();

        $validated = $request->validate([
            'tipo' => 'required|in:film,serie',
            'id' => 'required|integer',
        ]);

        $campo = $validated['tipo'] . '_preferiti';
        $preferiti = is_array($user->$campo) ? $user->$campo : [];

        if (!in_array($validated['id'], $preferiti)) {
            $preferiti[] = $validated['id'];
            $user->$campo = $preferiti;
            $user->save();
        }

        return response()->json(['messaggio' => ucfirst($validated['tipo']) . ' aggiunto ai preferiti']);
    }

    /**
     * Rimuovi un contenuto dai preferiti
     */
    public function rimuoviPreferito(Request $request)
    {
        $user = $this->getUserModel();

        $validated = $request->validate([
            'tipo' => 'required|in:film,serie',
            'id' => 'required|integer',
        ]);

        $campo = $validated['tipo'] . '_preferiti';
        $preferiti = collect(is_array($user->$campo) ? $user->$campo : [])
            ->reject(fn($id) => $id == $validated['id'])
            ->values()
            ->toArray();

        $user->$campo = $preferiti;
        $user->save();

        return response()->json(['messaggio' => ucfirst($validated['tipo']) . ' rimosso dai preferiti']);
    }

    /**
     * Elenco preferiti dell’utente
     */
    public function listaPreferiti()
    {
        $user = $this->getUserModel();

        $film = Film::whereIn('id', $user->film_preferiti ?? [])->get(['id', 'titolo']);
        $serie = Serie::whereIn('id', $user->serie_preferiti ?? [])->get(['id', 'titolo']);

        return response()->json([
            'film_preferiti' => $film,
            'serie_preferite' => $serie,
        ]);
    }

    /**
     * Registra la visualizzazione di un contenuto
     */
    public function registraVisualizzazione(Request $request)
    {
        $user = $this->getUserModel();

        $validated = $request->validate([
            'tipo' => 'required|in:film,episodio',
            'id' => 'required|integer',
        ]);

        Visualizzazione::create([
            'user_id' => $user->id,
            'tipo' => $validated['tipo'],
            'contenuto_id' => $validated['id'],
        ]);

        return response()->json(['messaggio' => 'Visualizzazione registrata']);
    }

    /**
     * Cronologia visualizzazioni dell’utente
     */
    public function cronologia()
    {
        $user = $this->getUserModel();

        $cronologia = Visualizzazione::where('user_id', $user->id)
            ->latest()
            ->take(50)
            ->get();

        return response()->json($cronologia);
    }
}
