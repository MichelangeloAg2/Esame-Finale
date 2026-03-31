<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComuneSeeder extends Seeder
{
    public function run()
    {
        DB::table('comune')->truncate();

        $csv = storage_path('app/csv/comuniItaliani.csv');
        $file = fopen($csv, 'r');

        $rows = [];
        while (($data = fgetcsv($file, 10000, ',')) !== false) {
            // Gestione dei CAP multipli 

            $primoCap = intval($data[11]);
            $secondoCap = intval($data[10]);
            if ($primoCap != 0 && $secondoCap != 0) {

                for ($cap = $primoCap; $cap <= $secondoCap; $cap++) {
                    $rows[] = $this->buildRow($data[1], $data[2], $data[5], $data[6], $cap);
                }

                continue;
            } else {

                $rows[] = $this->buildRow($data[1], $data[2], $data[5], $data[6], $data[9]);
            }
        }


        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('comune')->insert($chunk);
        }
        fclose($file);
    }


    private function buildRow($nome, $regione, $sigla, $codice, $cap)
    {
        return [
            'nomeComune' => $nome,
            'regione' => $regione,
            'siglaProvincia' => $sigla,
            'codice_catastale' => $codice,
            'cap' => str_pad((string)$cap, 5, '0', STR_PAD_LEFT),
            'created_at' => now(),
            'updated_at' => now()
        ];
    }
}
