<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\Film;
use App\Models\Serie;
use App\Models\Episodio;

class MediaController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:api');
        $this->middleware('ruolo:admin')->only('upload');
    }
    /**
     * Carica un file multimediale (solo admin)
     */
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tipo' => 'required|in:film,serie,episodio',
            'id' => 'required|integer',
            'file' => 'required|file|mimes:jpg,jpeg,png,mp4,mov,avi|max:51200', // max 50MB
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $tipo = $request->input('tipo');
        $id = $request->input('id');
        $file = $request->file('file');

        // Determina cartella di destinazione
        $directory = "media/{$tipo}s";

        // Cast string per evitare warning Intelephense
        $path = (string) $file->store($directory, 'public');

        // Recupera il modello corretto
        switch ($tipo) {
            case 'film':
                $modello = Film::find($id);
                break;
            case 'serie':
                $modello = Serie::find($id);
                break;
            case 'episodio':
                $modello = Episodio::find($id);
                break;
            default:
                return response()->json(['error' => 'Tipo non valido'], 400);
        }

        if (!$modello) {
            Storage::disk('public')->delete($path);
            return response()->json(['error' => ucfirst($tipo) . ' non trovato'], 404);
        }

        // Salva percorso file nel modello
        $estensione = strtolower($file->getClientOriginalExtension());
        $campo = in_array($estensione, ['mp4', 'mov', 'avi'])
            ? 'video_path'
            : 'image_path';

        $modello->$campo = $path;
        $modello->save();

        return response()->json([
            'message' => 'File caricato con successo',
            'path' => Storage::url($path),
        ]);
    }

    /**
     * Recupera un file (immagine o video)
     */
    public function mostra($tipo, $id)
    {
        switch ($tipo) {
            case 'film':
                $modello = Film::find($id);
                break;
            case 'serie':
                $modello = Serie::find($id);
                break;
            case 'episodio':
                $modello = Episodio::find($id);
                break;
            default:
                return response()->json(['error' => 'Tipo non valido'], 400);
        }

        if (!$modello) {
            return response()->json(['error' => ucfirst($tipo) . ' non trovato'], 404);
        }

        $media = [
            'image' => $modello->image_path ? Storage::url($modello->image_path) : null,
            'video' => $modello->video_path ? Storage::url($modello->video_path) : null,
        ];

        return response()->json($media);
    }

    /**
     * Elimina file associati a un contenuto
     */
    public function elimina($tipo, $id)
    {
        switch ($tipo) {
            case 'film':
                $modello = Film::find($id);
                break;
            case 'serie':
                $modello = Serie::find($id);
                break;
            case 'episodio':
                $modello = Episodio::find($id);
                break;
            default:
                return response()->json(['error' => 'Tipo non valido'], 400);
        }

        if (!$modello) {
            return response()->json(['error' => ucfirst($tipo) . ' non trovato'], 404);
        }

        if ($modello->image_path) Storage::disk('public')->delete($modello->image_path);
        if ($modello->video_path) Storage::disk('public')->delete($modello->video_path);

        $modello->update(['image_path' => null, 'video_path' => null]);

        return response()->json(['message' => 'Media eliminati correttamente']);
    }
}
