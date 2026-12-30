<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediclaimCalculatorCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'url' => $this->url,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            'products_count' => $this->when(
                isset($this->products_count),
                fn () => (int) $this->products_count
            ),
            'products' => MediclaimCalculatorProductResource::collection($this->whenLoaded('products')),
            'created_at' => optional($this->created_at)->toISOString(),
            'updated_at' => optional($this->updated_at)->toISOString(),
        ];
    }
}
