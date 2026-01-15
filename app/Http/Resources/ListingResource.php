<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListingResource extends JsonResource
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
            'sellerId' => $this->sellerId,
            'seller' => $this->when($this->relationLoaded('seller'), [
                'id' => $this->seller?->id,
                'name' => $this->seller?->name,
                'email' => $this->seller?->email,
                'phone' => $this->seller?->phone,
                'role' => $this->seller?->role,
            ]),
            'title' => $this->title,
            'description' => $this->description,
            'price' => [
                'amount' => (float) $this->price,
                'currency' => $this->currency,
                'formatted' => $this->formatted_price,
            ],
            'specs' => $this->specs,
            'main_specs' => $this->main_specs,
            'km' => $this->km,
            'vin' => $this->vin,
            'images' => $this->image_urls,
            'first_image' => $this->first_image,
            'location' => [
                'lat' => $this->location['lat'] ?? null,
                'lon' => $this->location['lon'] ?? null,
                'region' => $this->location['region'] ?? null,
                'address' => $this->location['address'] ?? null,
                'formatted' => $this->location_text,
            ],
            'status' => $this->status,
            'nipa_score' => $this->nipa_score,
            'views' => $this->views,
            'published_at' => $this->published_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}