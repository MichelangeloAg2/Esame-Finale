<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessioneUtente extends Model
{
    use HasFactory;

    protected $table = 'user_sessions';
    protected $primaryKey = 'idSessione';
    protected $fillable = ['idUtente', 'jwt_token', 'ultimo_accesso', 'scadenza'];
}
