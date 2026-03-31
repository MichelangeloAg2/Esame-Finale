<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContattoPassword extends Model
{
    use HasFactory;
    protected $table = "utenti_password";
    protected $primaryKey = "idUtentePassword";

    protected $fillable = [
        'idUtente',
        'psw',
        'sale'
    ];

    //--------PUBLIC---------------------------------

    /**
     * Ritorna il record della password in vigore
     * 
     * @param integer $idUtente
     * @return \App\Models\Password
     */

    public static function passwordAttuale($idUtente)
    {
        return ContattoPassword::where("idUtente", $idUtente)
            ->orderBy("idUtentePassword", "desc")
            ->first();
    }
}
