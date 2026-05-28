<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'name' => $this->product_name,
            'price' => (float) $this->price,
            'quantity' => $this->quantity,
            'color' => $this->product_color_hex,
            'image' => $this->product_image,
            'subtotal' => (float) $this->price * $this->quantity,
        ];
    }
}
