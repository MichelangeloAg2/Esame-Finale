<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Illuminate\Support\Carbon;
use App\Models\ContattoRuolo;
use App\Models\Pagamento;
use App\Models\Indirizzi;
use App\Models\Credito;
use App\Models\Preferiti;

class Utente extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'utente';
    protected $primaryKey = 'idUtente';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nome',
        'cognome',
        'sesso',
        'email',
        'codice_fiscale',
        'password',
        'ruolo',
        'crediti',
        'telefono',
        'indirizzo',
        'citta',
        'cap',
        'paese',
        'password',
        'abbonamento_attivo',
        'idUtenteStato',

    ];

    protected $hidden = [
        'password',
        'secret_jwt',
        'jwt_token',
        'remember_token',
    ];

    protected $casts = [
        'film_preferiti' => 'array',
        'serie_preferiti' => 'array',
        'abbonamento_attivo' => 'boolean',
        'locked_until' => 'datetime',
        'crediti' => 'decimal:2',
        'idUtentestato' => 'integer',
    ];

    // --------------------------
    // RELAZIONI
    // --------------------------

    /**
     * Ruoli assegnati all'utente
     */

    public function ruoli()
    {
        return $this->belongsToMany(
            ContattoRuolo::class,
            'utente_utenteRuoli',
            'idUtente',
            'idUtenteRuolo'
        );
    }

    /**
     * Relazione ai pagamenti
     */
    public function pagamenti()
    {
        return $this->hasMany(Pagamento::class, 'idUtente', 'idUtente');
    }

    /**
     * Indirizzi utente
     */
    public function indirizzi()
    {
        return $this->hasMany(Indirizzi::class, 'idUtente', 'idUtente');
    }

    /**
     * Credito utente
     */
    public function credito()
    {
        return $this->hasOne(Credito::class, 'utente_id', 'idUtente');
    }

    /**
     * Film e serie preferiti
     */
    public function preferiti()
    {
        return $this->hasMany(Preferiti::class, 'idUtente', 'idUtente');
    }

    // --------------------------
    // GESTIONE CREDITI
    // --------------------------
    public function aggiungiCrediti($importo)
    {
        $this->crediti += $importo;
        $this->save();
    }

    public function scalaCrediti($importo)
    {
        if ($this->crediti >= $importo) {
            $this->crediti -= $importo;
            $this->save();
            return true;
        }
        return false;
    }

    // --------------------------
    // LOGIN SECURITY
    // --------------------------
    public function isLocked(): bool
    {
        if (!$this->locked_until) return false;
        return Carbon::now()->lessThan($this->locked_until);
    }

    public function incrementFailedAttempt(int $maxAttempts = 4, int $lockMinutes = 15)
    {
        $this->tentativi_login++;
        if ($this->tentativi_login >= $maxAttempts) {
            $this->locked_until = Carbon::now()->addMinutes($lockMinutes);
            $this->tentativi_login = 0;
        }
        $this->save();
    }

    public function resetFailedAttempts()
    {
        $this->tentativi_login = 0;
        $this->locked_until = null;
        $this->save();
    }

    // --------------------------
    // JWT REQUIRED METHODS
    // --------------------------
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    // --------------------------
    // HELPERS
    // --------------------------
    public function haRuolo($ruolo)
    {
        // Controllo rapido se il ruolo di default è uguale
        if ($this->ruolo === $ruolo) return true;

        // Controllo ruoli assegnati
        return $this->ruoli->contains('nome', $ruolo);
    }



    //-----------------------------
    //ASSEGNAZIONE RUOLO ALL'ISCRIZIONE
    //-----------------------------
    protected static function booted()
    {
        static::created(function ($utente) {

            $ruolo = ContattoRuolo::where('nome', 'Utente')->first();

            if ($ruolo) {
                $utente->ruoli()->attach($ruolo->idUtenteRuolo);
            }
        });
    }
}
