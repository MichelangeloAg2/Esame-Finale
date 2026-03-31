<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Nazione;
use App\Http\Resources\v1\NazioneResource;
use Illuminate\Http\Request;

class NazioneController extends Controller
{
    /**
     * Display a listing of the resource.
     * 
     * @return JsonResource
     */
    public function index()
    {

        return Nazione::all();
    }


    /**
     * Display a listing of the resource.
     * @param string $iso
     * @return JsonResource
     */
    public function showByIso($iso) {}


    /**
     * Store a newly created resource in storage.
     * @param Illuminate\Http\Request $request
     * @return JsonResource
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     * @param Illuminate\Http\Request $request
     * @return JsonResource
     */
    public function show(Nazione $nazione)
    {
        return new NazioneResource($nazione);
    }

    /**
     * Update the specified resource in storage.
     * @param Illuminate\Http\Request $request
     * @param \App\Models\Nazione $nazione
     * @return JsonResource
     */
    public function update(Request $request, Nazione $nazione)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param Illuminate\Http\Request $request
     * @param \App\Models\Nazione $nazione
     * @return JsonResource
     */
    public function destroy(Nazione $nazione)
    {
        //
    }
}
