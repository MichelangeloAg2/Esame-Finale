<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipologiaIndirizzo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tipologiaIndirizzi';

    protected $primaryKey = 'idTipologiaIndirizzo';

    protected $fillable = [
        'nome'
    ];

    /**
     * relazione con indirizzi
     */
    public function indirizzi()
    {
        return $this->hasMany(
            Indirizzi::class,
            'idTipologiaIndirizzo',
            'idTipologiaIndirizzo'
        );
    }
}
