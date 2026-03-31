<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoricoPassword extends Model
{
    use HasFactory;

    protected $table = 'password_history';
    protected $primaryKey = 'idPassword';
    protected $fillable = ['idUtente', 'password_hash'];
}
