<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configurazione extends Model
{
    protected $table = 'configurazioni';

    protected $primaryKey = 'idConfigurazione';

    protected $fillable = [
        'chiave',
        'valore',
    ];

    public $timestamps = true;

    /**
     * Legge il valore di una chiave di configurazione
     */
    public static function leggiValore($chiave)
    {
        $record = self::where('chiave', $chiave)->first();

        if ($record !== null) {
            return $record->valore;
        }

        return null;
    }
}
