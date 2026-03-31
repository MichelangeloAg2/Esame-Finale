<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\TipologiaIndirizzo;

class TipologiaIndirizziController extends Controller
{
    public function index()
    {
        return response()->json(
            TipologiaIndirizzo::all()
        );
    }
}
