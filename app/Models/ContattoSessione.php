<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\Static_;
use Symfony\Component\Translation\Loader\FileLoader;

class ContattoSessione extends Model
{
    use HasFactory;
    protected $table = "contattiSessioni";
    protected $primaryKey = "idUtenteSessione";

    protected $fillable = [
        'idUtente',
        'token',
        'inizioSessione'
    ];

    //----PUBLIC----------------------------------------

    /**
     * Aggiungo sessione per il contatto ed il token passato
     * 
     * @param integer $idUtente
     * @param string $token
     */

    public static function aggiornaSessione($idUtente, $tk)
    {
        $where = ["idUtente" => $idUtente, "token" => $tk];
        $arr = ["inizioSessione" => time()];
        DB::table("contattiSessioni")->updateOrInsert($where, $arr);
    }

    //----------------------------------------------------------

    /**
     * Elimina la sessione per il contatto
     * 
     * @param integer $idUtente
     * 
     */

    public static function eliminaSessione($idUtente)
    {
        DB::table("contattiSessioni")->where("idUtente", $idUtente)->delete();
    }

    //------------------------------------------------------------+

    /**
     * Dati Sessione
     * 
     * @param strin $token
     * @return App\Model\ContattoSessione
     */

    public static function datiSessione($token)
    {
        if (ContattoSessione::esisteSessione($token)) {
            return ContattoSessione::where("token", $token)->get()->first();
        } else {
            return null;
        }
    }

    //---------------------------------------------------------------

    /**
     * Controllo se esiste la sessione con il token passato
     * 
     * @param string $token
     * @return bpplean 
     */

    public static function esisteSessione($token)
    {
        return DB::table("contattiSessioni")->where("token", $token)->exists();
    }
}
