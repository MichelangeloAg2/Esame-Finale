<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Http\Resources\v1\CategoriaResource;

class CategoriaController
{
    // Elenco categorie (visibile a tutti)
    public function index()
    {
        return CategoriaResource::collection(Categoria::all());
    }

    // Mostra singola categoria
    public function show($id)
    {
        $categoria = Categoria::find($id);

        if (!$categoria) {
            return response()->json(['errore' => 'Categoria non trovata'], 404);
        }


        return new CategoriaResource($categoria);
    }

    // Crea una nuova categoria (solo admin)
    public function store(Request $request)
    {
        $this->authorizeAdmin($request);

        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descrizione' => 'nullable|string',
        ]);

        $categoria = Categoria::create($validated);

        return response()->json([
            'messaggio' => 'Categoria creata con successo',
            'categoria' => new CategoriaResource($categoria)
        ], 201);
    }

    // Aggiorna una categoria (solo admin)
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin($request);

        $categoria = Categoria::find($id);
        if (!$categoria) {
            return response()->json(['errore' => 'Categoria non trovata'], 404);
        }

        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descrizione' => 'nullable|string',
        ]);

        $categoria->update($validated);

        return response()->json([
            'messaggio' => 'Categoria aggiornata con successo',
            'categoria' => new CategoriaResource($categoria)
        ]);
    }

    // Elimina una categoria (solo admin)
    public function destroy(Request $request, $id)
    {
        $this->authorizeAdmin($request);

        $categoria = Categoria::find($id);
        if (!$categoria) {
            return response()->json(['errore' => 'Categoria non trovata'], 404);
        }

        $categoria->delete();

        return response()->json(['messaggio' => 'Categoria eliminata correttamente']);
    }

    // Funzione di controllo ruolo admin
    private function authorizeAdmin(Request $request)
    {
        $user = auth('api')->user();

        if (!$user || $user->role !== 'admin') {
            abort(response()->json(['errore' => 'Accesso riservato agli amministratori'], 403));
        }
    }
}
