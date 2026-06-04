<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => (float) $this->price,
            'old_price' => $this->old_price ? (float) $this->old_price : null,
            'rating' => (float) $this->rating,
            'stock' => $this->stock,
            'is_new' => $this->is_new,
            'is_promo' => $this->is_promo,
            'sku' => $this->sku,
            'tva' => (float) $this->tva,
            'free_delivery' => (bool) $this->free_delivery,
            'features' => $this->features ?? [],
            'specifications' => $this->specifications ?? [],
            'images' => ProductImageResource::collection($this->whenLoaded('images')),
            'colors' => ProductColorResource::collection($this->whenLoaded('colors')),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'reviews_count' => $this->whenCounted('reviews'),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
