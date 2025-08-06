<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'company_name' =>$this->company_name,
            'order_type' => $this->TypeText,
            'order_date' =>$this->order_date,
            'status' =>$this->StatusText,
        ];
    }
}
