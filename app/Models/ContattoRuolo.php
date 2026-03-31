<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContattoRuolo extends Model
{
    use HasFactory,
        SoftDeletes;

    protected $table = "utenteRuoli";

    protected $primaryKey = "idUtenteRuolo";
    protected $fillable = [
        'nome'
    ];

        //----------PUBLIC----------------
    /**
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */

    public function utenti()
    {
        return $this->belongsToMany(
            ContattoAbilita::class,
            'utente_utenteRuoli',
            'idUtenteRuolo',
            'idUtenteAbilita'
        );
    }
    public function abilita()
    {
        return $this->belongsToMany(
            ContattoAbilita::class,
            'utenteRuoli_utentiAbilita',
            'idUtenteRuolo',
            'idUtenteAbilita'
        );
    }


        //--------------------------------------------------

    /**
     * aggiungere abilità per il ruolo
     * 
     * @param integer $idCRuolo
     * @param string|array $idAbilita
     * @return Collection
     */

    public static function aggiungiRuoloAbilita($idRuolo, $idAbilita)
    {
        $ruolo = ContattoRuolo::where("idUtenteRuolo", $idRuolo)->firstOrFail();
        if (is_string($idAbilita)) {
            $tmp = explode(',', $idAbilita);
        } else {
            $tmp = $idAbilita;
        }
        $ruolo->abilita()->attach($tmp);
        return $ruolo->abilita;
    }
}
