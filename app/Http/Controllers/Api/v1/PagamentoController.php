<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Utente;
use App\Models\Pagamento;
use Illuminate\Support\Carbon;

class PagamentoController extends Controller
{
    /**
     * Mostra tutti i metodi di pagamento dell’utente autenticato
     */
    public function index()
    {
        $utente = Utente::find(Auth::id());
        if (!$utente) {
            return response()->json(['errore' => 'Utente non trovato'], 404);
        }

        return response()->json($utente->pagamenti()->get());

        $user = Auth::guard('api')->user();
        $abbonamento = Pagamento::where('user_id', $user->idUtente)->latest()->first();

        return response()->json($abbonamento);
    }

    /**
     * Aggiunge un nuovo metodo di pagamento
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'metodo_pagamento' => 'required|string|max:100',
            'numero_carta' => 'nullable|string|max:20',
            'scadenza' => 'nullable|date',
            'cvv' => 'nullable|string|max:5',
        ]);

        $utente = Utente::find(Auth::id());
        if (!$utente) {
            return response()->json(['errore' => 'Utente non trovato'], 404);
        }

        $pagamento = $utente->pagamenti()->create($validated);

        return response()->json([
            'messaggio' => 'Metodo di pagamento aggiunto con successo',
            'pagamento' => $pagamento
        ], 201);
    }

    /**
     * Aggiorna un metodo di pagamento esistente
     */
    public function update(Request $request, $id)
    {
        $utente = Utente::find(Auth::id());
        if (!$utente) {
            return response()->json(['errore' => 'Utente non trovato'], 404);
        }

        $pagamento = $utente->pagamenti()->findOrFail($id);
        $pagamento->update($request->only(['metodo', 'numero_carta', 'scadenza', 'cvv']));

        return response()->json([
            'messaggio' => 'Metodo di pagamento aggiornato correttamente',
            'pagamento' => $pagamento
        ]);
    }

    /**
     * Elimina un metodo di pagamento
     */
    public function destroy($id)
    {
        $utente = Utente::find(Auth::id());
        if (!$utente) {
            return response()->json(['errore' => 'Utente non trovato'], 404);
        }

        $pagamento = $utente->pagamenti()->findOrFail($id);
        $pagamento->delete();

        return response()->json([
            'messaggio' => 'Metodo di pagamento eliminato con successo'
        ]);
    }
    /**
     * Visualizza l’abbonamento dell’utente autenticato
     */


    /**
     * Attiva o rinnova un abbonamento
     */
    public function attiva(Request $request)
    {
        $validated = $request->validate([
            'tipo_abbonamento' => 'required|in:mensile,trimestrale,annuale',
            'metodo_pagamento' => 'nullable|string|max:255',
        ]);

        $user = Auth::guard('api')->user();

        // Durata in base al tipo
        $durata = match ($validated['tipo_abbonamento']) {
            'mensile' => 30,
            'trimestrale' => 90,
            'annuale' => 365,
        };

        $inizio = Carbon::now();
        $fine = $inizio->copy()->addDays($durata);

        $abbonamento = Pagamento::create([
            'user_id' => $user->idUtente,
            'tipo_abbonamento' => $validated['tipo_abbonamento'],
            'inizio_abbonamento' => $inizio,
            'fine_abbonamento' => $fine,
            'stato' => 'attivo',
            'metodo_pagamento' => $validated['metodo_pagamento'] ?? null,
        ]);

        return response()->json([
            'messaggio' => 'Abbonamento attivato con successo',
            'abbonamento' => $abbonamento,
        ], 201);
    }

    /**
     * Disdice un abbonamento
     */
    public function disdici($id)
    {
        $user = Auth::guard('api')->user();
        $abbonamento = Pagamento::where('user_id', $user->idUtente)->findOrFail($id);

        $abbonamento->update(['stato' => 'cancellato']);

        return response()->json(['messaggio' => 'Abbonamento disdetto correttamente']);
    }
}
