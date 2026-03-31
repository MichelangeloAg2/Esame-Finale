<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Models\Film;
use App\Models\Serie;
use App\Models\Episodio;


class CatalogoController extends Controller
{
    /**
     *  Elenco generale contenuti (film + serie)
     */
    public function index(Request $request)
    {
        $film = Film::with('categoria')->latest()->get(['id', 'titolo', 'anno_uscita', 'category_id']);
        $serie = Serie::withCount('episodi')->latest()->get(['id', 'titolo', 'stagioni']);

        return response()->json([
            'film' => $film,
            'serie' => $serie,
        ]);
    }

    /**
     * Ricerca contenuti per titolo o categoria
     */
    public function ricerca(Request $request)
    {
        $query = $request->input('q');
        $categoria = $request->input('categoria');

        $film = Film::when($query, fn($q) => $q->where('titolo', 'like', "%$query%"))
            ->when($categoria, fn($q) => $q->whereHas('categoria', fn($c) => $c->where('nome', $categoria)))
            ->get(['id', 'titolo', 'anno_uscita']);

        $serie = Serie::when($query, fn($q) => $q->where('titolo', 'like', "%$query%"))
            ->get(['id', 'titolo', 'stagioni']);

        return response()->json([
            'film' => $film,
            'serie' => $serie,
        ]);
    }

    /**
     * Mostra dettaglio film
     */
    public function film($id)
    {
        $film = Film::with('categoria')->find($id);

        if (!$film) {
            return response()->json(['message' => 'Film non trovato'], 404);
        }

        return response()->json([
            'data' => [
                'id' => $film->id,
                'titolo' => $film->titolo,
                'descrizione' => $film->descrizione,
                'anno_uscita' => $film->anno_uscita,
                'categoria' => $film->categoria->nome ?? null,
            ]
        ], 200);
    }

    /**
     * Mostra dettaglio serie con episodi
     */
    public function serie($id)
    {
        $serie = Serie::with('episodi')->findOrFail($id);
        return response()->json($serie);
    }

    /**
     * Mostra dettaglio episodio singolo
     */
    public function episodio($id)
    {
        $episodio = Episodio::with('serie')->findOrFail($id);
        return response()->json($episodio);
    }

    /**
     *  Elenco categorie disponibili
     */
    public function categorie()
    {
        return response()->json(Categoria::all(['id', 'nome']));
    }
}
