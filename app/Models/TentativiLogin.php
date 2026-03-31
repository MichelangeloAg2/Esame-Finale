<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TentativiLogin extends Model
{
    use HasFactory;

    protected $table = 'login_attempts';
    protected $primaryKey = 'idAttempt';
    protected $fillable = ['idUtente', 'email', 'ip_address', 'success'];
}
