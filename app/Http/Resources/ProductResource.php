<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
        return [
            'name' =>$this->name,
            'price' =>$this->price,
            'expected_price' =>$this->expected_price,
            'quantity' =>$this->quantity,
            'description' =>$this->description,
            'thumbnail' =>Storage::url($this->thumbnail),
            'images' =>$this->images ? $this->images->map(function ($image) {
                return Storage::url($image);
            }) : [],

        ];

    }
}
