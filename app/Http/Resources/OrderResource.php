<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => '#' . $this->id,
            'date' => $this->created_at->format('d.m.Y'),
            'time' => $this->created_at->format('H:i'),
            'customer' => [
                'firstName' => $this->first_name,
                'lastName' => $this->last_name,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
            ],
            'items' => $this->items->map(fn ($item) => [
                'id' => $item->product_id,
                'name' => $item->product?->name ?? 'Товар удалён',
                'category' => $item->product?->category?->name ?? '',
                'price' => $item->price,
                'quantity' => $item->quantity,
                'image' => $item->product?->image ?? '',
            ])->values(),
            'total' => $this->total_price,
            'status' => $this->status === 'pending' ? 'processing' : $this->status,
        ];
    }
}
