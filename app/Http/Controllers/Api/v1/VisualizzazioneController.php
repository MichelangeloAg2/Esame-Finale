<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Visualizzazione;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VisualizzazioneController extends Controller
{
    /**
     * Mostra la cronologia dell’utente autenticato
     */
    public function index()
    {
        $utente = Auth::guard('api')->user();

        $storico = Visualizzazione::where('utente_id', $utente->idUtente)
            ->with(['film', 'episodio'])
            ->orderByDesc('data_ultima_visione')
            ->get();

        return response()->json($storico);
    }

    /**
     * Registra o aggiorna una visualizzazione
     */
    public function registra(Request $request)
    {
        $validated = $request->validate([
            'film_id' => 'nullable|exists:films,id',
            'episodio_id' => 'nullable|exists:episodi,id',
            'secondi_guardati' => 'required|integer|min:0',
        ]);

        $utente = Auth::guard('api')->user();

        $vis = Visualizzazione::updateOrCreate(
            [
                'utente_id' => $utente->idUtente,
                'film_id' => $validated['film_id'] ?? null,
                'episodio_id' => $validated['episodio_id'] ?? null,
            ],
            [
                'secondi_guardati' => $validated['secondi_guardati'],
                'data_ultima_visione' => now(),
            ]
        );

        return response()->json([
            'messaggio' => 'Visualizzazione aggiornata',
            'dati' => $vis
        ], 201);
    }

    /**
     * Cancella una voce della cronologia
     */
    public function destroy($id)
    {
        $utente = Auth::guard('api')->user();
        $vis = Visualizzazione::where('utente_id', $utente->idUtente)
            ->findOrFail($id);
        $vis->delete();

        return response()->json(['messaggio' => 'Voce rimossa dalla cronologia']);
    }
}
