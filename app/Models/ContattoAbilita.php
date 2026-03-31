<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContattoAbilita extends Model
{
    use SoftDeletes;

    protected $table = 'utenteAbilita';
    protected $primaryKey = 'idUtenteAbilita';

    protected $fillable = [
        'nome',
        'abilita'
    ];

    public function ruoli()
    {
        return $this->belongsToMany(
            ContattoRuolo::class,
            'utenteRuolo_utentiAbilita',
            'idUtenteAbilita',
            'idUtenteRuolo'
        );
    }
}
