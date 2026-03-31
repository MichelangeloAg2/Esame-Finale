<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;

class EncryptCookies
{
    public function handle($request, Closure $next)
    {
        try {

            // Verifica token
            $token = JWTAuth::getToken();
            if (!$token)
                return response()->json(['message' => 'Token non trovato'], 401);

            $user = JWTAuth::setToken($token)->authenticate();
            if (!$user)
                return response()->json(['message' => 'Utente non trovato'], 404);

            // Controllo token salvato nel DB
            if ($user->jwt_token !== (string) $token)
                return response()->json(['message' => 'Token non riconosciuto'], 401);
        } catch (TokenExpiredException $e) {
            return response()->json(['message' => 'Token scaduto'], 401);
        } catch (TokenInvalidException $e) {
            return response()->json(['message' => 'Token non valido'], 401);
        } catch (Exception $e) {
            return response()->json(['message' => 'Autenticazione fallita'], 401);
        }

        return $next($request);
    }
}
