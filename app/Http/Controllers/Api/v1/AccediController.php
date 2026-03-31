<?php

namespace App\Http\Controllers\Api\v1;

use App\Helpers\AppHelper;
use App\Http\Controllers\Controller;
use App\Models\ContattoAuth;
use App\Models\ContattoPassword;
use App\Models\ContattoAccesso;
use App\Models\Configurazione;
use App\Models\ContattoSessione;
use App\Models\Utente;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use PhpParser\Node\Stmt\Static_;

class AccediController extends Controller
{
    //---PUBLIC-----//

    /**
     * Cerco Hash utente nel DB 
     * 
     * @param string $utente
     * @param string $hash
     * @return AppHelpers\ritornoCustom
     */

    public function searchMail($utente)
    {
        $tmp = (ContattoAuth::esisteUtente($utente)) ? true : false;
        return AppHelper::rispostaCustom($tmp);
    }


//------------------//

    /**
     * Ingresso login
     * 
     *  @param string $utente
     * @param string $hash
     * @return AppHelpers\ritornoCustom
     */

    public function show($utente, $hash = null)
    {
        if ($hash == null) {
            return AccediController::controlloUtente($utente);
        } else {
            return AccediController::controlloPassword($utente, $hash);
        }
    }

//-------------------//

    /**
     * Creo il Token
     * 
     * @return AppHelper\rispostaCustom
     */

    public static function testToken()
    {
        $utente = hash("sha512", trim("admin@codex.local"));
        $password = hash("sha512", trim("AdminPass123!"));
        $sale = hash("sha512", trim("Sale"));
        $sfida = hash("sha512", trim("Sfida"));
        $secretJWT = hash("sha512", trim("Secret"));
        $auth = ContattoAuth::where('user', $utente)->firstOrFail();
        if ($auth != null) {
            $auth->inizioSfida = time();
            //$auth->sfida = $sfida
            $auth->secretJWT = $secretJWT;
            $auth->save();

            $recordPassword = ContattoPassword::passwordAttuale($auth->idUtente);
            if ($recordPassword != null) {
                $recordPassword->sale = $sale;
                $recordPassword->psw = $password;
                $recordPassword->save();

                //$cipher= AppHelper::creaPasswordCifrata($password, $sale, $sfida)
                $cipher = AppHelper::nascondiPassword($password, $sale);
                $tk = AppHelper::creaTokenSessione($auth->idUtente, $secretJWT);
                $dati = array("token" => $tk, "xLogin" => $cipher);
                $sessione = ContattoSessione::where("idUtente", $auth->idUtente)->firstOrFail();
                $sessione->token = $tk;
                $sessione->inizioSessione = time();
                $sessione->save();
                return response()->json(
                    AppHelper::rispostaCustom($dati)
                );
            }
        }
    }

//-------------//
    /**
     * Verifica token alle chiamate
     * 
     * @param string $utente
     * @return AppHelper\rispostaCustom 
     */

    public static function verificaToken($token)
    {
        $rit = null;
        $sessione = ContattoSessione::datiSessione($token);
        if ($sessione != null) {
            $inizioSessione = $sessione->inizioSessione;
            $durataSessione = Configurazione::leggiValore("durataSessione");
            $scadenzaSessione = $inizioSessione + $durataSessione;

            if (time() < $scadenzaSessione) {
                $auth = ContattoAuth::where("idUtente", $sessione->idUtente)->first();
                if ($auth != null) {
                    $secretJWT = $auth->secretJWT;
                    $payload = AppHelper::validaToken($token, $secretJWT, $sessione);
                    if ($payload != null) {
                        $utente = Utente::find($sessione->idUtente);
                        Auth::setUser($utente);
                        $rit = $payload;
                    } else {
                        abort(403, "ERR-6");
                    }
                } else {
                    abort(403, "ERR-5");
                }
            } else {
                abort(403, "ERR-4");
            }
        } else {
            abort(403, "ERR-3");
        }
        return $rit;
    }

    //--------PROTECTED---------------------------------------------------//
    //-------------------------------------------------------------------------------------//

    /**
     * Controllo la validità dell'Utente
     * 
     * @param string $utente
     * @return AppHelper\rispostaCustom
     */

    protected static function controlloUtente($utente)
    {
        //$sfida = hash("sha512", trim($tr::random(200)));
        $sale = hash("sha512", trim(Str::random(200)));
        if (ContattoAuth::esisteUtenteValidoPerLogin($utente)) {
            $auth = ContattoAuth::where('user', $utente)->first();
            $auth->secretJWT = hash("sha512", trim(Str::random(200)));
            $auth->inizioSfida = time();
            $auth->save();
            $recordPassword = ContattoPassword::passwordAttuale($auth->idUtente);
            $recordPassword->sale = $sale;
            $recordPassword->save();
        } else {
            //non esiste
        }
        $dati = array("sale" => $sale);

        return response()->json(
            AppHelper::rispostaCustom($dati)
        );
    }

    //----------------------------------------------------------

    /**
     * Punto ingresso per Login 
     * 
     * @param string $utente
     * @param string $hash
     * @return AppHelper\rispostaCustom 
     */
    protected static function controlloPassword($utente, $hashClient)
    {
        if (ContattoAuth::esisteUtenteValidoPerLogin($utente)) {
            //Caso in cui esiste
            $auth = ContattoAuth::where('user', $utente)->first();
            //$sfida = $auth->$sfida
            $secretJWT = $auth->secretJWT;
            $inizioSfida = $auth->inizioSfida;
            $durataSfida = Configurazione::leggiValore("durataSfida");
            $maxTentativi = Configurazione::leggiValore("maxLoginErrati");
            $scadenzaSfida = $inizioSfida + $durataSfida;
            if (time() < $scadenzaSfida) {
                $tentativi = ContattoAccesso::contaTentativi($auth->idUtente);
                if ($tentativi < $maxTentativi - 1) {
                    //si prosegue
                    $recordPassword = ContattoPassword::passwordAttuale($auth->idUtente);
                    if (!$recordPassword) {
                        abort(403, "Password non trovata");
                    }
                    $password = $recordPassword->psw;
                    $sale = $recordPassword->sale;
                    $passwordNascostaDB = AppHelper::nascondiPassword($password, $sale);
                    if ($hashClient == $passwordNascostaDB) {
                        //Login corretto, si crea il token
                        $tk = AppHelper::creaTokenSessione($auth->idUtente, $secretJWT);
                        ContattoAccesso::eliminaTentativi($auth->idUtente);
                        $accesso = ContattoAccesso::aggiungiAccesso($auth->idUtente);

                        ContattoSessione::eliminaSessione($auth->idUtente);
                        ContattoSessione::aggiornaSessione($auth->idUtente, $tk);

                        $dati = array("tk" => $tk);

                        return response()->json(
                            AppHelper::rispostaCustom($dati)
                        );
                    } else {
                        ContattoAccesso::aggiungiTentativoFallito($auth->idUtente);
                        abort(403, "ERR-L4");
                    }
                } else {
                    abort(403, "ERR-L3");
                }
            } else {
                ContattoAccesso::aggiungiTentativoFallito($auth->idUtente);
                abort(403, "ERR-L2");
            }
        } else {
            abort(403, "ERR-L1");
        }
    }

    //Solo per AuthController 
    public static function loginUser($utente, $hashClient)
    {
        return self::controlloPassword($utente, $hashClient);
    }
}
