<?php

namespace App\Http\Resources\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class UtenteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->idUtente,
            'nome' => $this->nome,
            'cognome' => $this->cognome,
            'email' => $this->email,
            'ruolo' => $this->ruolo,
            'crediti' => (float) $this->crediti,
            'creato_il' => $this->created_at?->toDateTimeString(),
        ];
    }
}
