<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrdersResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'quantity'   => $this->quantity,
            'unit_price' => $this->unit_price,
            'total'      => $this->total,
            'status'     => $this->status,
            'notes'      => $this->notes,
            'client_id'  => $this->client_id,
            'product_id' => $this->product_id,

            // Eliminamos la llamada a ClientsResource para evitar el bucle infinito
            // 'client'  => new ClientsResource($this->whenLoaded('client')),

            // Mantenemos el producto para ver qué componente tecnológico compró
            'product'    => new ProductsResource($this->whenLoaded('product')),

            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
