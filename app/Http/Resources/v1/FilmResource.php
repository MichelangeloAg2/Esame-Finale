<?php

namespace App\Http\Resources\v1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\v1\CategoriaResource;;

class FilmResource extends JsonResource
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
            'id' => $this->id,
            'titolo' => $this->titolo,
            'descrizione' => $this->descrizione,
            'anno_uscita' => $this->anno_uscita,
            'durata' => $this->durata,
            'regista' => $this->regista,
            'copertina' => $this->copertina,
            'categoria' => new CategoriaResource($this->whenLoaded('categoria')),
            'creato_il' => $this->created_at?->toDateTimeString(),
        ];
    }
}
