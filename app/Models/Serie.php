<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Episodio;
use App\Models\Categoria;

class Serie extends Model
{
    use HasFactory;
    protected $table = 'serie';

    protected $fillable = [
        'titolo',
        'descrizione',
        'anno_inizio',
        'anno_fine',
        'stagioni',
        'regista',
        'interpreti',
        'categoria_id',
        'locandina',
        'video',
    ];

    // Relazione con categoria
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    // Relazione con episodi (che creeremo dopo)
    public function episodi()
    {
        return $this->hasMany(Episodio::class, 'serie_id', 'id');
    }
}
