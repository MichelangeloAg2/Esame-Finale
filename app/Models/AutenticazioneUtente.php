<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AutenticazioneUtente extends Model
{
    protected $table = 'autenticazioni_utenti';
    protected $primaryKey = 'idAutenticazione';

    protected $fillable = [
        'idUtente',
        'salt',
        'secret_jwt',
        'jwt_token',
        'tentativi_login',
        'locked_until',
    ];

    public function utente()
    {
        return $this->belongsTo(Utente::class, 'idUtente', 'idUtente');
    }
}
