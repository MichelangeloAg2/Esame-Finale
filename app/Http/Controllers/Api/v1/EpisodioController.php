<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Episodio;
use App\Models\Serie;
use App\Http\Resources\v1\EpisodioResource;

class EpisodioController extends Controller
{
    /**
     * Lista di tutti gli episodi (solo admin)
     */
    public function index()
    {
        $episodi = Episodio::with('serie:id,titolo')
            ->select('id', 'titolo', 'numero_episodio', 'stagione', 'data_uscita', 'serie_id')
            ->orderBy('stagione')
            ->orderBy('numero_episodio')
            ->get();
        return EpisodioResource::collection($episodi);
    }

    /**
     * Crea un nuovo episodio
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titolo' => 'required|string|max:255',
            'numero_episodio' => 'required|integer|min:1',
            'stagione' => 'required|integer|min:1',
            'descrizione' => 'nullable|string',
            'data_uscita' => 'nullable|date',
            'serie_id' => 'required|exists:serie,id',
        ]);

        $episodio = Episodio::create($validated);

        return response()->json([
            'messaggio' => 'Episodio creato con successo',
            'episodio' => new EpisodioResource($episodio)
        ], 201);
    }

    /**
     * Mostra un singolo episodio
     */
    public function show($id)
    {
        $episodio = Episodio::with('serie:id,titolo,stagioni')
            ->findOrFail($id);
        return new EpisodioResource($episodio);
    }

    /**
     *  Aggiorna un episodio
     */
    public function update(Request $request, $id)
    {
        $episodio = Episodio::findOrFail($id);

        $validated = $request->validate([
            'titolo' => 'nullable|string|max:255',
            'numero_episodio' => 'nullable|integer|min:1',
            'stagione' => 'nullable|integer|min:1',
            'descrizione' => 'nullable|string',
            'data_uscita' => 'nullable|date',
            'serie_id' => 'nullable|exists:serie,id',
        ]);

        $episodio->update($validated);

        return response()->json([
            'messaggio' => 'Episodio aggiornato correttamente',
            'episodio' => new EpisodioResource($episodio)
        ]);
    }

    /**
     * Elimina un episodio
     */
    public function destroy($id)
    {
        $episodio = Episodio::findOrFail($id);
        $episodio->delete();

        return response()->json(['messaggio' => 'Episodio eliminato correttamente']);
    }
}
