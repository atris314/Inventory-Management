<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'id' =>$this->id,
            'name' =>$this->name,
            'code' => $this->code,
            'weight' =>$this->weight,
            'type' =>$this->type,
            'origin_country' =>$this->origin_country,
            'destination_country' =>$this->destination_country,
        ];
    }
}
