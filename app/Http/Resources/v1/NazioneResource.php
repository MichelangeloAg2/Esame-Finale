<?php

namespace App\Http\Resources\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class NazioneResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return $this->getCampi();
    }

    protected function getCampi()
    {
        return [
            'id' => $this->idNazione,
            'nome' => $this->nome,
            'iso' => $this->iso,
            'iso3' => $this->iso3,
            'prefissoTelefonico' => $this->prefissoTelefonisco,

        ];
    }
}
