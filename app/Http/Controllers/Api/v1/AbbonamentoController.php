<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pagamento;
use Carbon\Carbon;

class AbbonamentoController
{
    /**
     * Controlla lo stato dell’abbonamento di un utente.
     * Restituisce 200 se l’abbonamento è attivo, altrimenti 403/401.
     */
    public function verifica(Request $request)
    {
        $utente = Auth::guard('api')->user();

        if (!$utente) {
            return response()->json([
                'errore' => 'Accesso negato. Devi effettuare il login.'
            ], 401);
        }

        // Gli admin hanno sempre accesso
        if ($utente->ruolo === 'admin') {
            return response()->json(['status' => 'ok', 'messaggio' => 'Accesso consentito (admin)'], 200);
        }

        // Controlla l’abbonamento attivo usando idUtente
        $abbonamento = Pagamento::where('user_id', $utente->idUtente)
            ->where('stato', 'attivo')
            ->orderByDesc('fine_abbonamento')
            ->first();

        if (!$abbonamento || Carbon::parse($abbonamento->fine_abbonamento)->isPast()) {
            return response()->json([
                'errore' => 'Abbonamento non attivo o scaduto.'
            ], 403);
        }

        return response()->json([
            'status' => 'ok',
            'messaggio' => 'Abbonamento attivo',
            'scadenza' => $abbonamento->fine_abbonamento
        ], 200);
    }
}
