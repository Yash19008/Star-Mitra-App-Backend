<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediclaimCalculatorProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'category_id' => (int) $this->category_id,
            'category_name' => $this->when(
                $this->relationLoaded('category'),
                fn () => optional($this->category)->name
            ),
            'name' => $this->name,
            'product_id' => $this->product_id,
            'url' => $this->effective_url,
            'is_upcoming' => (bool) $this->is_upcoming,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            'created_at' => optional($this->created_at)->toISOString(),
            'updated_at' => optional($this->updated_at)->toISOString(),
        ];
    }
}
