<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Carta;
use App\Models\Pagamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CartaController extends Controller
{
    /**
     * Restituisce tutte le carte salvate dell’utente autenticato
     */
    public function index()
    {
        $utente = Auth::user();

        if (!$utente) {
            return response()->json(['message' => 'Utente non autenticato'], 401);
        }

        $carte = Carta::where('utente_id', $utente->idUtente)->get();

        return response()->json([
            'data' => $carte,
        ]);
    }

    /**
     * Aggiunge una nuova carta di pagamento
     */
    public function store(Request $request)
    {
        $utente = Auth::user();

        if (!$utente) {
            return response()->json(['message' => 'Utente non autenticato'], 401);
        }

        $validator = Validator::make($request->all(), [
            'numero' => 'required|string|min:16|max:16',
            'cvv' => 'required|string|min:3|max:4',
            'scadenza' => 'required|date',
            'metodo_pagamento' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
            ], 422);
        }

        // Creazione della carta
        $carta = Carta::create([
            'numero' => $request->numero,
            'cvv' => $request->cvv,
            'scadenza' => $request->scadenza,
            'utente_id' => $utente->idUtente,
        ]);

        // Creazione del pagamento collegato
        Pagamento::create([
            'numero_carta' => $request->numero,
            'cvv' => $request->cvv,
            'scadenza' => $request->scadenza,
            'metodo_pagamento' => $request->metodo_pagamento,
            'idUtente' => $utente->idUtente,
        ]);

        return response()->json([
            'data' => [
                'id' => $carta->id,
                'numero' => $carta->numero,
                'scadenza' => $carta->scadenza,
            ]
        ], 201);
    }
}
