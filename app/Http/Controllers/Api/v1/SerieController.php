<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Serie;
use Illuminate\Http\Request;
use App\Http\Resources\v1\SerieTvResource;

class SerieController extends Controller
{
    // 🔍 Elenco serie con ricerca e filtri
    public function index(Request $request)
    {
        $query = Serie::with(['categoria', 'episodi']);

        // FILTRI DI RICERCA
        if ($request->filled('titolo')) {
            $query->where('titolo', 'like', '%' . $request->titolo . '%');
        }

        if ($request->filled('genere')) {
            $query->where('genere', 'like', '%' . $request->genere . '%');
        }

        if ($request->filled('stagioni')) {
            $query->where('stagioni', $request->stagioni);
        }

        if ($request->filled('categoria')) {
            $query->whereHas('categoria', function ($q) use ($request) {
                $q->where('nome', 'like', '%' . $request->categoria . '%');
            });
        }

        // ORDINAMENTO
        if ($request->filled('sort_by')) {
            $sortField = $request->sort_by;
            $sortOrder = $request->get('sort_order', 'asc');
            $query->orderBy($sortField, $sortOrder);
        }

        // PAGINAZIONE
        $serie = $query->get();
        return SerieTvResource::collection($serie);
    }

    // Mostra una singola serie
    public function show($id)
    {
        $serie = Serie::with(['categoria', 'episodi'])->find($id);

        if (!$serie) {
            return response()->json(['errore' => 'Serie non trovata'], 404);
        }


        return new SerieTvResource($serie);
    }

    // Crea nuova serie
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titolo' => 'required|string|max:255',
            'descrizione' => 'nullable|string',
            'genere' => 'nullable|string|max:100',
            'stagioni' => 'nullable|integer|min:1',
            'categoria_id' => 'nullable|exists:categoria,id',
        ]);

        $serie = Serie::create($validated);

        return response()->json([
            'messaggio' => 'Serie creata con successo',
            'serie' => new SerieTvResource($serie)
        ], 201);
    }

    // Aggiorna serie
    public function update(Request $request, $id)
    {
        $serie = Serie::findOrFail($id);

        $validated = $request->validate([
            'titolo' => 'sometimes|string|max:255',
            'descrizione' => 'sometimes|string',
            'genere' => 'sometimes|string|max:100',
            'stagioni' => 'sometimes|integer|min:1',
            'categoria_id' => 'sometimes|exists:categories,id',
        ]);

        $serie->update($validated);

        return response()->json([
            'messaggio' => 'Serie aggiornata con successo',
            'serie' => new SerieTvResource($serie)
        ]);
    }

    // Elimina serie
    public function destroy($id)
    {
        $serie = Serie::find($id);

        if (!$serie) {
            return response()->json(['errore' => 'Serie non trovata'], 404);
        }

        $serie->delete();

        return response()->json(['messaggio' => 'Serie eliminata correttamente']);
    }
}
