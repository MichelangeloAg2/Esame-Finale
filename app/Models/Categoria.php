<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categoria';
    use HasFactory;

    protected $fillable = [
        'nome',
        'descrizione',
    ];

    // Relazione con Film
    public function films()
    {
        return $this->hasMany(Film::class);
    }

    // Relazione con Serie
    public function series()
    {
        return $this->hasMany(Serie::class, 'categoria_id');
    }
}
