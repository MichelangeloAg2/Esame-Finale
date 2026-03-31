<?php

namespace App\Http\Resources\v1;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\v1\CategoriaResource;
use App\Http\Resources\v1\EpisodioResource;

class SerieTvResource extends JsonResource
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
            'anno_inizio' => $this->anno_inizio,
            'anno_fine' => $this->anno_fine,
            'stagioni' => $this->stagioni,
            'regista' => $this->regista,
            'interpreti' => $this->interpreti,
            'copertina' => $this->copertina,
            'categoria' => new CategoriaResource($this->whenLoaded('categoria')),
            'episodi' => EpisodioResource::collection($this->whenLoaded('episodi')),
            'creato_il' => $this->created_at?->toDateTimeString(),
        ];
    }
}
