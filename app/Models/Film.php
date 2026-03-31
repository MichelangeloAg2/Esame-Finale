<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;
    protected $table = 'film';

    protected $fillable = [
        'titolo',
        'descrizione',
        'anno_uscita',
        'durata',
        'regista',
        'interpreti',
        'categoria_id',
        'genere',
        'locandina',
        'video'
    ];

    // Relazione con la categoria
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }


    public function visualizzazioni()
    {
        return $this->hasMany(Visualizzazione::class, 'film_id', 'id');
    }
}
