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
        return [
            'id' => $this->id,
            'number' => $this->number,
            'shop' => $this->shop->name,
            'customer_name' => $this->customer_name,
            'total' => $this->total,
            'status' => $this->status->value,
            'ordered_at' => $this->ordered_at->toIso8601String(),
        ];
    }
}
