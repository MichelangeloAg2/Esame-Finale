<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Utente;

class CreditoController extends Controller
{
    public function saldo()
    {
        $utente = Auth::guard('api')->user();

        if (!$utente instanceof Utente) {
            return response()->json(['errore' => 'Utente non autenticato'], 401);
        }

        return response()->json([
            'crediti' => number_format($utente->crediti, 2, ',', '.') . ' €'
        ]);
    }

    public function ricarica(Request $request)
    {
        $validated = $request->validate([
            'importo' => 'required|numeric|min:1'
        ]);

        $utente = Auth::guard('api')->user();

        if (!$utente instanceof Utente) {
            return response()->json(['errore' => 'Utente non autenticato'], 401);
        }

        // controllo del ruolo
        if (!$utente->haRuolo('user') && !$utente->haRuolo('admin')) {
            return response()->json(['errore' => 'Accesso non autorizzato'], 403);
        }

        $utente->crediti += $validated['importo'];
        $utente->save();

        return response()->json([
            'messaggio' => 'Ricarica completata con successo',
            'nuovo_saldo' => $utente->crediti
        ]);
    }

    public function usaCredito(Request $request)
    {
        $validated = $request->validate([
            'importo' => 'required|numeric|min:1'
        ]);

        $utente = Auth::guard('api')->user();

        if (!$utente instanceof Utente) {
            return response()->json(['errore' => 'Utente non autenticato'], 401);
        }

        if ($utente->crediti < $validated['importo']) {
            return response()->json(['errore' => 'Crediti insufficienti'], 400);
        }

        $utente->crediti -= $validated['importo'];
        $utente->save();

        return response()->json([
            'messaggio' => 'Pagamento effettuato con successo',
            'saldo_rimanente' => $utente->crediti
        ]);
    }
}
