<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Indirizzi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'indirizzi';

    protected $fillable = [
        'idUtente',
        'idTipologiaIndirizzo',
        'via',
        'citta',
        'cap',
        'provincia',
        'stato'
    ];

    public function utente()
    {
        return $this->belongsTo(Utente::class, 'idUtente', 'idUtente');
    }

    public function tipologia()
    {
        return $this->belongsTo(
            TipologiaIndirizzo::class,
            'idTipologiaIndirizzo',
            'idTipologiaIndirizzo'
        );
    }
}
