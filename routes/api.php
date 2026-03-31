<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Api\v1\AccediController;
use App\Http\Controllers\Api\v1\ProfiloController;
use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\CategoriaController;
use App\Http\Controllers\Api\v1\FilmController;
use App\Http\Controllers\Api\v1\SerieController;
use App\Http\Controllers\Api\v1\EpisodioController;
use App\Http\Controllers\Api\v1\PreferitiController;
use App\Http\Controllers\Api\v1\PagamentoController;
use App\Http\Controllers\Api\v1\CreditoController;
use App\Http\Controllers\Api\v1\CartaController;
use App\Http\Controllers\Api\v1\IndirizziController;
use App\Http\Controllers\Api\v1\NazioneController;
use App\Http\Controllers\Api\v1\ComuneController;
use App\Http\Controllers\Api\v1\VisualizzazioneController;
use App\Http\Controllers\Api\v1\AdminController;
use App\Http\Controllers\Api\v1\DebugController;
use App\Http\Controllers\Api\v1\MediaController;
use App\Http\Controllers\Api\v1\UtenteMediaController;
use App\Http\Controllers\Api\v1\CatalogoController;

if (!defined('_VERS')) define('_VERS', 'v1');

// ─────────────────────────────────────────────
// API VERSIONATE
// ─────────────────────────────────────────────
Route::prefix('v1')->group(function () {

    // ───────────────────────────────
    // DEBUG
    // ───────────────────────────────
    Route::get('/debug', [DebugController::class, 'index']);

    // ───────────────────────────────
    // AUTENTICAZIONE
    // ───────────────────────────────
    Route::post('/registrazione', [AuthController::class, 'registrazione']);
    Route::get('/login/{utente}/{hash?}', [AccediController::class, 'show']);
    Route::get('/login-test', [AccediController::class, 'testToken']);
    Route::get('/comuni', [ComuneController::class, 'cercaComuni']);
    Route::get('/comuni/cap', [ComuneController::class, 'getCapByComune']);

    Route::middleware(['verifica.token'])->group(function () {
        Route::get('/profilo/base', [AuthController::class, 'me']);
        Route::get('/me', [AuthController::class, 'me']); // alias per test
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    // ───────────────────────────────
    // PREFERITI
    // ───────────────────────────────
    Route::middleware(['verifica.token'])->group(function () {
        Route::get('/preferiti', [PreferitiController::class, 'index']);
        Route::post('/preferiti', [PreferitiController::class, 'aggiungi']);
        Route::delete('/preferiti/{id}', [PreferitiController::class, 'rimuovi']);
    });

    // ───────────────────────────────
    // PROFILO, INDIRIZZI E PAGAMENTI
    // ───────────────────────────────
    Route::middleware(['verifica.token'])->group(function () {
        // Profilo
        Route::get('/profilo', [ProfiloController::class, 'mostra']);
        Route::put('/profilo', [ProfiloController::class, 'aggiornaProfilo']);
        Route::get('/profilo/pagamenti', [ProfiloController::class, 'storicoPagamenti']);

        // Indirizzi
        Route::get('/indirizzi', [IndirizziController::class, 'index']);
        Route::post('/indirizzi', [IndirizziController::class, 'store']);
        Route::put('/indirizzi/{id}', [IndirizziController::class, 'update']);
        Route::delete('/indirizzi/{id}', [IndirizziController::class, 'destroy']);

        // Pagamenti e abbonamento
        Route::get('/pagamenti', [PagamentoController::class, 'index']);
        Route::post('/pagamenti', [PagamentoController::class, 'store']);
        Route::put('/pagamenti/{id}', [PagamentoController::class, 'update']);
        Route::delete('/pagamenti/{id}', [PagamentoController::class, 'destroy']);

        Route::get('/abbonamento', [PagamentoController::class, 'index']);
        Route::post('/abbonamento/attiva', [PagamentoController::class, 'attiva']);
        Route::delete('/abbonamento/{id}', [PagamentoController::class, 'disdici']);
    });

    // ───────────────────────────────
    // CREDITI E CARTE
    // ───────────────────────────────
    Route::middleware(['verifica.token'])->group(function () {
        // Crediti
        Route::get('/crediti', [CreditoController::class, 'saldo']);
        Route::post('/crediti/ricarica', [CreditoController::class, 'ricarica']);
        Route::post('/crediti/usa', [CreditoController::class, 'usaCredito'])->name('crediti.usa');

        // Carte
        Route::get('/carte', [CartaController::class, 'index']);
        Route::post('/carte', [CartaController::class, 'store']);
        Route::put('/carte/{id}/predefinita', [CartaController::class, 'impostaPredefinita']);
        Route::delete('/carte/{id}', [CartaController::class, 'destroy']);
    });

    // ───────────────────────────────
    // AREA AMMINISTRATIVA
    // ───────────────────────────────
    Route::middleware(['verifica.token', 'ruolo:Amministratore'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);

        // Gestione utenti
        Route::get('/utenti', [AdminController::class, 'listaUtenti']);
        Route::get('/utenti/{id}', [AdminController::class, 'mostraUtente']);
        Route::put('/utenti/{id}', [AdminController::class, 'aggiornaUtente']);
        Route::delete('/utenti/{id}', [AdminController::class, 'eliminaUtente']);

        // Gestione contenuti multimediali
        Route::get('/contenuti', [AdminController::class, 'listaContenuti']);
        Route::post('/film', [AdminController::class, 'creaFilm']);
        Route::post('/serie', [AdminController::class, 'creaSerie']);
        Route::post('/episodio', [AdminController::class, 'creaEpisodio']);
        Route::put('/contenuti/{tipo}/{id}', [AdminController::class, 'aggiornaContenuto']);
        Route::delete('/contenuti/{tipo}/{id}', [AdminController::class, 'eliminaContenuto']);

        // Gestione pagamenti
        Route::get('/pagamenti', [AdminController::class, 'listaPagamenti']);
        Route::delete('/pagamenti/{id}', [AdminController::class, 'eliminaPagamento']);

        // Gestione file multimediali
        Route::prefix('media')->group(function () {
            Route::post('/upload', [MediaController::class, 'upload']);
            Route::get('/{tipo}/{id}', [MediaController::class, 'mostra']);
            Route::delete('/{tipo}/{id}', [MediaController::class, 'elimina']);
        });
    });

    // ───────────────────────────────
    // CATALOGO (accessibile a user e admin)
    // ───────────────────────────────

    Route::get('/film', [FilmController::class, 'index']);
    Route::get('/film/{id}', [FilmController::class, 'show']);
    Route::get('/serie', [SerieController::class, 'index']);
    Route::get('/serie/{id}', [SerieController::class, 'show']);
    Route::get('/episodi/{id}', [EpisodioController::class, 'show']);


    // ───────────────────────────────
    // VISUALIZZAZIONI (solo abbonati)
    // ───────────────────────────────
    Route::middleware(['verifica.token', 'abbonamento'])->group(function () {
        Route::get('/visualizzazioni', [VisualizzazioneController::class, 'index']);
        Route::post('/visualizzazioni', [VisualizzazioneController::class, 'registra']);
        Route::delete('/visualizzazioni/{id}', [VisualizzazioneController::class, 'destroy']);
    });

    // ───────────────────────────────
    // HOME PUBBLICA (solo guest)
    // ───────────────────────────────
    Route::get('/home', fn() => response()->json(['messaggio' => 'Benvenuto su CodeX Streaming!']));
    Route::get('/nazioni', [NazioneController::class, 'index']);
    Route::get('/nazioni/{nazione}', [NazioneController::class, 'show']);
    Route::get('/comune', [ComuneController::class, 'index']);
    Route::get('/comune/{comune}', [ComuneController::class, 'show']);



    //-----------------------------------
    //CATEGORIE
    //-----------------------------------

    Route::get('/categorie', [CategoriaController::class, 'index']);
});


Route::get('/test', function () {
    return response()->json(['message' => 'API funzionante']);
});
// Fallback GENERALE (fuori da /v1)
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Route non trovata.',
    ], 404);
});
