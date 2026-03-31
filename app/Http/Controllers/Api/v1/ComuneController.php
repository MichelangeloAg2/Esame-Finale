<?php

namespace App\Http\Controllers\Api\v1;

use App\Models\Comune;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\v1\ComuneResource;
use Illuminate\Support\Facades\DB;

class ComuneController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Comune::all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    public function cercaComuni(Request $request)
    {
        $query = $request->query('q');

        return DB::table('comune')
            ->select('nomeComune', 'codice_catastale')
            ->where('nomeComune', 'like', "%$query%")
            ->groupBy('nomeComune', 'codice_catastale')
            ->orderBy('nomeComune')
            ->limit(100)
            ->get();
    }

    public function getCapByComune(Request $request)
    {
        $nome = $request->query('nome');

        return DB::table('comune')
            ->where('nomeComune', $nome)
            ->whereNotNull('cap')
            ->distinct()
            ->orderBy('cap')
            ->pluck('cap');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Comune  $comune
     * @return JsonResource
     */
    public function show(Comune $comune)
    {
        return new ComuneResource($comune);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Comune  $comune
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Comune $comune)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Comune  $comune
     * @return \Illuminate\Http\Response
     */
    public function destroy(Comune $comune)
    {
        //
    }
}
