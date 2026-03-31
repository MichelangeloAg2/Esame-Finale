<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Utente;
use App\Models\ContattoAuth;
use App\Models\ContattoPassword;
use App\Models\ContattoSessione;
use Illuminate\Support\Str;

class UtenteSeeder extends Seeder
{
    public function run(): void
    {
        $utenti = [
            [
                'nome' => 'Admin',
                'cognome' => 'Root',
                'email' => 'admin@codex.local',
                'password' => 'AdminPass123!',
                'ruolo' => 'admin',
                'crediti' => 1000,
                'abbonamento_attivo' => true,
            ],
            [
                'nome' => 'Mario',
                'cognome' => 'Rossi',
                'email' => 'mario@codex.local',
                'password' => 'UserPass123!',
                'ruolo' => 'user',
                'crediti' => 50,
                'abbonamento_attivo' => true,
            ],
            [
                'nome' => 'Guest',
                'cognome' => 'User',
                'email' => 'guest@codex.local',
                'password' => 'GuestPass123!',
                'ruolo' => 'guest',
                'crediti' => 0,
                'abbonamento_attivo' => false,
            ],
        ];

        foreach ($utenti as $data) {

            // CREA UTENTE BASE
            $utente = Utente::create([
                'nome' => $data['nome'],
                'cognome' => $data['cognome'],
                'email' => $data['email'],
                'password' => hash('sha512', $data['password']),
                'codice_fiscale' => strtoupper(Str::random(16)),
                'ruolo' => $data['ruolo'],
                'crediti' => $data['crediti'],
                'abbonamento_attivo' => $data['abbonamento_attivo'],
                'film_preferiti' => json_encode([]),
                'serie_preferiti' => json_encode([]),
            ]);

            //  HASH 
            $userHash = hash("sha512", trim($data['email']));
            $sale = hash("sha512", trim(Str::random(200)));
            $passwordHash = hash("sha512", trim($data['password']));

            // CONTATTO AUTH
            ContattoAuth::create([
                'idUtente' => $utente->idUtente,
                'user' => $userHash,
                'sfida' => null,
                'secretJWT' => null,
                'inizioSfida' => null,
            ]);

            // CONTATTO PASSWORD
            ContattoPassword::create([
                'idUtente' => $utente->idUtente,
                'psw' => $passwordHash,
                'sale' => $sale,
            ]);
        }
    }
}
