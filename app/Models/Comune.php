<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comune extends Model
{
    use SoftDeletes;

    protected $table = 'comune';

    protected $primaryKey = 'idComune';

    protected $fillable = [
        'nomeComune',
        'regione',
        'provincia',
        'siglaProvincia',
        'codice_catastale',
        'cap'
    ];
}
