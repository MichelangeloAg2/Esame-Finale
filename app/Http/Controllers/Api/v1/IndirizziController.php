<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Indirizzi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IndirizziController extends Controller
{
    public function index()
    {
        $user = Auth::guard('api')->user();

        $indirizzi = Indirizzi::where('idUtente', $user->idUtente)->get();

        return response()->json($indirizzi);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idTipologiaIndirizzo' => 'required|exists:tipologiaIndirizzi,idTipologiaIndirizzo',
            'via' => 'required|string|max:255',
            'citta' => 'required|string|max:100',
            'cap' => 'required|string|max:10',
            'provincia' => 'required|string|max:100',
            'stato' => 'required|string|max:100',
        ]);

        $user = Auth::guard('api')->user();

        $indirizzo = new Indirizzi($validated);
        $indirizzo->idUtente = $user->idUtente;

        $indirizzo->save();

        return response()->json($indirizzo, 201);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::guard('api')->user();

        $indirizzo = Indirizzi::where('idUtente', $user->idUtente)
            ->findOrFail($id);

        $indirizzo->update($request->all());

        return response()->json($indirizzo);
    }

    public function destroy($id)
    {
        $user = Auth::guard('api')->user();

        $indirizzo = Indirizzi::where('idUtente', $user->idUtente)
            ->findOrFail($id);

        $indirizzo->delete();

        return response()->json([
            'messaggio' => 'Indirizzo eliminato'
        ]);
    }
}
