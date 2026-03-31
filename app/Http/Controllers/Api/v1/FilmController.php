<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\Request;
use App\Http\Resources\v1\FilmResource;

class FilmController extends Controller
{
    // Elenco film con ricerca e filtri
    public function index(Request $request)
    {
        $query = Film::with('categoria');

        // FILTRI OPZIONALI
        if ($request->filled('titolo')) {
            $query->where('titolo', 'like', '%' . $request->titolo . '%');
        }

        if ($request->filled('regista')) {
            $query->where('regista', 'like', '%' . $request->regista . '%');
        }

        if ($request->filled('anno')) {
            $query->where('anno_uscita', $request->anno);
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
        $films = $query->get();
        return response()->json($films);
        //return FilmResource::collection($films);
    }

    // Mostra un singolo film
    public function show($id)
    {
        $film = Film::with('categoria')->find($id);

        if (!$film) {
            return response()->json(['errore' => 'Film non trovato'], 404);
        }
        return new FilmResource($film);
    }

    // Crea un nuovo film
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titolo' => 'required|string|max:255',
            'descrizione' => 'nullable|string',
            'anno_uscita' => 'nullable|digits:4|integer',
            'durata' => 'nullable|integer|min:1',
            'regista' => 'nullable|string|max:255',
            'categoria_id' => 'required|exists:categoria,categoria_id',
            'genere' => 'sometimes|string|max:255',
            'locandina' => 'nullable|image|mimes:jpg,jpeg,png',
            'video' => 'nullable|mimes:mp4,mov,avi'
        ]);

        // LOCANDINA
        if ($request->hasFile('locandina')) {
            $validated['locandina'] = $request->file('locandina')
                ->store('locandine', 'public');
        }

        //  VIDEO
        if ($request->hasFile('video')) {
            $validated['video'] = $request->file('video')
                ->store('video', 'public');
        }

        $film = Film::create($validated);

        return response()->json([
            'messaggio' => 'Film creato con successo',
            'film' => new FilmResource($film)
        ], 201);
    }

    // Aggiorna un film
    public function update(Request $request, $id)
    {
        dd($request->all(), $request->file());
        $film = Film::findOrFail($id);

        $validated = $request->validate([
            'titolo' => 'sometimes|string|max:255',
            'descrizione' => 'sometimes|string',
            'anno_uscita' => 'sometimes|digits:4|integer',
            'durata' => 'sometimes|integer|min:1',
            'regista' => 'sometimes|string|max:255',
            'categoria_id' => 'sometimes|exists:categoria,categoria_id',
            'genere' => 'sometimes|string|max:255',
            'locandina' => 'nullable|image|mimes:jpg,jpeg,png',
            'video' => 'nullable|mimes:mp4,mov,avi'
        ]);

        //  LOCANDINA
        if ($request->hasFile('locandina')) {
            $validated['locandina'] = $request->file('locandina')
                ->store('locandine', 'public');
        }

        //  VIDEO
        if ($request->hasFile('video')) {
            $validated['video'] = $request->file('video')
                ->store('video', 'public');
        }

        $film->update($validated);

        return response()->json([
            'messaggio' => 'Film aggiornato con successo',
            'film' => new FilmResource($film)
        ]);
    }

    // Elimina un film
    public function destroy($id)
    {
        $film = Film::find($id);

        if (!$film) {
            return response()->json(['errore' => 'Film non trovato'], 404);
        }

        $film->delete();

        return response()->json(['messaggio' => 'Film eliminato correttamente']);
    }
}
