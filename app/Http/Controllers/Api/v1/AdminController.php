<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Utente;
use App\Models\Film;
use App\Models\Serie;
use App\Models\Episodio;
use App\Models\Categoria;
use App\Models\Pagamento;
use App\Models\Visualizzazione;

class AdminController extends Controller
{
    /**
     * DASHBOARD PRINCIPALE
     */
    public function dashboard()
    {
        $dati = [
            'utenti_totali' => Utente::count(),
            'abbonati' => Utente::where('abbonamento_attivo', true)->count(),
            'film' => Film::count(),
            'serie' => Serie::count(),
            'episodi' => Episodio::count(),
            'visualizzazioni' => Visualizzazione::count(),
            'entrate_totali' => Pagamento::sum('importo')
        ];

        $topFilm = Film::withCount('visualizzazioni')
            ->orderByDesc('visualizzazioni_count')
            ->take(5)
            ->get(['id', 'titolo']);

        $topSerie = Serie::withCount('episodi')
            ->orderByDesc('episodi_count')
            ->take(5)
            ->get(['id', 'titolo']);

        return response()->json([
            'statistiche' => $dati,
            'top_film' => $topFilm,
            'top_serie' => $topSerie
        ]);
    }

    // ───────────────────────────────────────────────
    // GESTIONE UTENTI
    // ───────────────────────────────────────────────

    public function listaUtenti()
    {
        return response()->json(
            Utente::select(
                'idUtente',
                'nome',
                'cognome',
                'email',
                'ruolo',
                'abbonamento_attivo',
                'crediti',
                'created_at'
            )->get()
        );
    }

    public function mostraUtente($id)
    {
        return response()->json(
            Utente::where('idUtente', $id)->firstOrFail()
        );
    }

    public function aggiornaUtente(Request $request, $id)
    {
        $utente = Utente::where('idUtente', $id)->firstOrFail();

        $validated = $request->validate([
            'nome' => 'nullable|string|max:255',
            'cognome' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:utente,email,' . $utente->idUtente . ',idUtente',
            'ruolo' => 'nullable|in:admin,user,guest',
            'crediti' => 'nullable|integer|min:0',
            'abbonamento_attivo' => 'nullable|boolean'
        ]);

        $utente->update($validated);

        return response()->json(['messaggio' => 'Utente aggiornato', 'utente' => $utente]);
    }

    public function eliminaUtente($id)
    {
        Utente::where('idUtente', $id)->firstOrFail()->delete();
        return response()->json(['messaggio' => 'Utente eliminato correttamente']);
    }

    // ───────────────────────────────────────────────
    // GESTIONE CONTENUTI MULTIMEDIALI
    // ───────────────────────────────────────────────

    public function listaContenuti()
    {
        return response()->json([
            'film' => Film::with('categoria')->get(),
            'serie' => Serie::with('categoria', 'episodi')->get(),
            'episodi' => Episodio::with('serie')->get(),
        ]);
    }

    public function creaFilm(Request $request)
    {
        $validated = $request->validate([
            'titolo' => 'required|string|max:255',
            'descrizione' => 'nullable|string',
            'anno_uscita' => 'nullable|integer',
            'durata' => 'nullable|integer',
            'regista' => 'nullable|string|max:255',
            'interpreti' => 'nullable|string|max:255',
            'genere' => 'nullable|string|max:255',
            'categoria_id' => 'required|exists:categoria,id',
            'locandina' => 'nullable|image|mimes:jpg,jpeg,png',
            'video' => 'nullable|mimes:mp4,mov,avi'
        ]);

        //  LOCANDINA
        if ($request->hasFile('locandina')) {
            $path = $request->file('locandina')->store('film', 'public');
            $validated['locandina'] = $path;
        }

        //  VIDEO
        if ($request->hasFile('video')) {
            $path = $request->file('video')->store('film', 'public');
            $validated['video'] = $path;
        }

        $film = Film::create($validated);

        return response()->json([
            'messaggio' => 'Film creato con successo',
            'film' => $film
        ], 201);
    }

    public function creaSerie(Request $request)
    {
        $validated = $request->validate([
            'titolo' => 'required|string|max:255',
            'descrizione' => 'nullable|string',
            'anno_inizio' => 'nullable|integer',
            'anno_fine' => 'nullable|integer',
            'stagioni' => 'nullable|integer|min:1',
            'regista' => 'nullable|string|max:255',
            'interpreti' => 'nullable|string|max:255',
            'categoria_id' => 'required|exists:categoria,id',
            'poster' => 'nullable|string'
        ]);

        $serie = Serie::create($validated);

        return response()->json([
            'messaggio' => 'Serie creata con successo',
            'serie' => $serie
        ], 201);
    }

    public function creaEpisodio(Request $request)
    {
        $validated = $request->validate([
            'titolo' => 'required|string|max:255',
            'numero_episodio' => 'required|integer|min:1',
            'stagione' => 'required|integer|min:1',
            'descrizione' => 'nullable|string',
            'data_uscita' => 'nullable|date',
            'serie_id' => 'required|exists:serie,id',
            'video_path' => 'nullable|string'
        ]);

        $episodio = Episodio::create($validated);

        return response()->json(['messaggio' => 'Episodio creato', 'episodio' => $episodio], 201);
    }

    public function aggiornaContenuto(Request $request, $tipo, $id)
    {
        $model = $this->getModel($tipo)::findOrFail($id);

        $data = $request->all();

        unset(
            $data['id'],
            $data['categoria'],
            $data['created_at'],
            $data['updated_at']
        );

        //  LOCANDINA
        if ($request->hasFile('locandina')) {
            $path = $request->file('locandina')->store('film', 'public');
            $data['locandina'] = $path;
        }

        //  VIDEO
        if ($request->hasFile('video')) {
            $path = $request->file('video')->store('film', 'public');
            $data['video'] = $path;
        }

        if ($tipo === 'serie' && $request->hasFile('locandina')) {
            $path = $request->file('locandina')->store('serie', 'public');
            $data['locandina'] = $path;
        }

        if ($request->hasFile('video')) {
            $path = $request->file('video')->store('episodi', 'public');
            $validated['video'] = $path;
        }


        $model->update($data);

        return response()->json([
            'messaggio' => ucfirst($tipo) . ' aggiornato con successo',
            'contenuto' => $model->fresh()
        ]);
    }

    public function eliminaContenuto($tipo, $id)
    {
        $model = $this->getModel($tipo)::findOrFail($id);

        if (isset($model->poster)) {
            Storage::delete(str_replace('/storage/', 'public/', $model->poster));
        }

        if (isset($model->video)) {
            Storage::delete('public/' . $model->video);
        }

        $model->delete();

        return response()->json(['messaggio' => ucfirst($tipo) . ' eliminato correttamente']);
    }

    private function getModel($tipo)
    {
        return match ($tipo) {
            'film', 'films' => Film::class,
            'serie', 'series' => Serie::class,
            'episodio', 'episodi' => Episodio::class,
            default => abort(400, 'Tipo di contenuto non valido')
        };
    }

    // ───────────────────────────────────────────────
    // GESTIONE PAGAMENTI
    // ───────────────────────────────────────────────

    public function listaPagamenti()
    {
        return response()->json(
            Pagamento::with('utente:idUtente,nome,email')->get()
        );
    }

    public function eliminaPagamento($id)
    {
        Pagamento::findOrFail($id)->delete();
        return response()->json(['messaggio' => 'Pagamento eliminato']);
    }
}
