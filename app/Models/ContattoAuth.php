<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class ContattoAuth extends Model
{
    protected $table = "utenti_auth"; // nome reale tabella
    protected $primaryKey = "idUtenteAuth";

    protected $fillable = [
        'idUtente',
        'user',
        'sfida',
        'secretJWT',
        'inizioSfida'
    ];

    public function utente()
    {
        return $this->belongsTo(Utente::class, 'idUtente', 'idUtente');
    }

    // =========================================
    // Esiste utente valido per login
    // =========================================

    public static function esisteUtenteValidoPerLogin($user)
    {
        return self::where('user', $user)
            ->whereHas('utente', function ($q) {
                $q->whereNull('deleted_at');
            })
            ->exists();
    }

    // =========================================
    // Esiste utente
    // =========================================

    public static function esisteUtente($user)
    {
        return self::where('user', $user)->exists();
    }
}
