<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContattoAccesso extends Model
{
    use HasFactory;
    protected $table = "utentiAccessi";
    protected $fillable = ["idUtente", "autenticato", "ip"];

    //-------PUBLIC--------------------------------------------------------

    /**
     * Aggiungi tentativo fallito ad idUtente
     * 
     * @param string $idUtente
     */

    public static function aggiungiAccesso($idUtente)
    {
        ContattoAccesso::eliminaTentativi($idUtente);
        return ContattoAccesso::nuovoRecord($idUtente, 1);
    }

    //---------------------------------------------------------------------

    /**
     * Aggiungi tentativo fallito ad idUtente
     * 
     * @param string $idUtente
     */

    public static function aggiungiTentativoFallito($idUtente)
    {
        return ContattoAccesso::nuovoRecord($idUtente, 0);
    }

    //-----------------------------------------------------------------------------

    /**
     * Conteggio tentativi per idUtente non registrati
     * 
     * @param string $idUtente
     * @return integer
     */

    public static function contaTentativi($idUtente)
    {
        $tmp = ContattoAccesso::where("idUtente", $idUtente)->where("autenticato", 0)->count();
        return $tmp;
    }

    //----------------------------------------------------------------------

    public static function eliminaTentativi($idUtente)
    {
        return ContattoAccesso::where("idUtente", $idUtente)
            ->where("autenticato", 0)
            ->delete();
    }

     //----PROTECTED-------------------------------------------------
    /**
     * conta quanti tentativi per idUtente sono registrati
     * 
     * @param string $idUtente
     * @param boolean $autenticato
     * @return App\Models\Accesso
     */


    protected static function nuovoRecord($idUtente, $autenticato)
    {
        $tmp = ContattoAccesso::create([
            "idUtente" => $idUtente,
            "autenticato" => $autenticato,
            "ip" => request()->ip()
        ]);
        return $tmp;
    }
}
