<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DebugController extends Controller
{
    /**
     * Mostra un semplice messaggio di conferma che il file API è caricato.
     */
    public function index(Request $request)
    {
        return response()->json([
            'status' => 'ok',
            'message' => 'API routes file is loaded correctly'
        ]);
    }
}
