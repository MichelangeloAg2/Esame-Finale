<?php

namespace App\Helpers;

use \Firebase\JWT\JWT;
use App\Models\Utente;
use Illuminate\Support\Facades\DB;

class AppHelper
{
   //-------PUBLIC---------------

    /**
     * Toglie il Required alle rules di aggiornamento
     * 
     * @param array $rules
     * @return array
     */

    public static function aggiornaRegoleHelper($rules)
    {
        $newRules = array();
        foreach ($rules as $key => $value) {
            $newRules[$key] = str_replace("required", "", $value);
        }
        return $newRules;
    }

//-----------------------------------------

    /**
     * Unisci Password a Sale e fai HASH
     * 
     * @param string $testo da cifrare
     * @param string $chiave usata per cifrare
     * @return string
     */

    public static function cifra($testo, $chiave)
    {
        $testoCifrato = AesCtr::encrypt($testo, $chiave, 256);
        return base64_encode($testoCifrato);
    }

//-----------------------------------------

    /**
     * Estrae i nome dei campi dalle tabelle
     * 
     * @param array $tabelle
     * @return array
     */

    public static function colonneTabelleDB($tabella)
    {
        $SQL = "SELECT COLUMN_NAME FROM information_schema.columns WHERE table_schema='" . DB::connection()->getDatabaseName() . "' AND table_name='" . $tabella . "';";
        $tmp = DB::select($SQL);
        return $tmp;
    }

    /**
     * 
     * @param string $password 
     * @param string $sale
     * @param strin $sfida
     * @return array
     */

    public static function creaPasswordCifrata($password, $sale, $sfida)
    {
        $hashPasswordESale = AppHelper::nascondiPassword($password, $sale);
        $hashFinale = AppHelper::cifra($hashPasswordESale, $sfida);
        return $hashFinale;
    }

    //----------------------------------------

    /**
     * toglie il required alle Rules di aggiornamento
     * 
     * @param string $secretJWT come chiave 
     * @param integer $idUtente
     * @param string $secretJWT
     * @param integer $usaDa unixtime abilitazione uso token 
     * @param integer $usaDa unixtime scadenza uso token 
     * 
     * @return string
     */

    public static function creaTokenSessione($idUtente, $secretJWT, $usaDa = null, $scade = null)
    {
        $maxTime = 15 * 24 * 60 * 60; //scadenza token in 15 gg
        $recordUtente = Utente::where("idUtente", $idUtente)->first();
        $t = time();
        $nbf = ($usaDa == null) ? $t : $usaDa;
        $exp = ($scade == null) ? $nbf + $maxTime : $scade;
        $ruolo = $recordUtente->ruoli->first();

        $idRuolo = $ruolo ? $ruolo->idUtenteRuolo : null;

        $abilita = $ruolo ? $ruolo->abilita->toArray() : [];

        $abilita = array_map(function ($arr) {
            return $arr["idUtenteAbilita"];
        }, $abilita);

        $arr = array(
            "iss" => "www.codex.it",
            "aud" => null,
            "iat" => $t,
            "nbf" => $nbf,
            "exp" => $exp,
            "data" => array(
                "idUtente" => $idUtente,
                "idUtenteStato" => $recordUtente->idUtenteStato,
                "idUtenteRuolo" => $idRuolo,
                "abilita" => $abilita,
                "nome" => trim($recordUtente->nome . " " . $recordUtente->cognome)
            )
        );
        $token = JWT::encode($arr, $secretJWT, 'HS256');
        return $token;
    }

    /**
     * Unisci password e sale 
     * 
     * @param string $testo 
     * @param string $chiave usata per decifrare
     * @return string
     */

    public static function decifra($testoCifrato, $chiave)
    {
        $testoCrifrato = base64_decode($testoCifrato);
        return AesCtr::decrypt($testoCifrato, $chiave, 256);
    }

    //------------------------------------------------------

    /**
     * Controllo se è Amministratore 
     * 
     * @param string $idGruppo
     * @return boolean
     */
    public static function isAdmin($idGruppo)
    {
        return ($idGruppo == 1) ? true : false;
    }

    //----------------------------------------

    /**
     * Unisco Password e Sale 
     * 
     * @param string $ppassword
     * @param string $sale
     * @return string
     */

    public static function nascondiPassword($psw, $sale)
    {
        return hash("sha512", $psw . $sale);
    }

    //-------------------------------------------
    /**
     * Controllo esistenza utente passato 
     * @param boolean $successo TRUE se la richiesta è andata bene 
     * @param integer $codice STATUS della richiesta
     * @param array $dati Dati Richiesti 
     * @param string $messaggio 
     * @param array $errori
     * @return array
     */

    public static function rispostaCustom($dati, $msg = null, $err = null)
    {
        $response = array();
        $response["data"] = $dati;
        if ($msg != null) $response["message"] = $msg;
        if ($err != null) $response["error"] = $err;
        return $response;
    }

    //------------------------------------------
    /**
     * Validazione TOKEN
     * 
     * @param string $token
     * @param string $messaggio
     * @param array $errori
     * @return object
     */

    public static function validaToken($token, $secretJWT, $sessione)
    {
        $rit = null;
        $payload = JWT::decode($token, $secretJWT, array('HS256'));
        //echo ("valida 1)
        if ($payload->iat <= $sessione->inizioSessione) {
            if ($payload->data->idUtente == $sessione->idUtente) {
                $rit = $payload;
            }
        }
        return $rit;
    }
}
