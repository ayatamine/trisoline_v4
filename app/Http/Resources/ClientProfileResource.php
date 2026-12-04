<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
       return[
            "id"=> $this->client?->id,
            "user_id"=> $this->id,
            "name" =>$this->name,
            "email" =>$this->email,
            "phone_number" =>$this->client?->phone_number,
            "country" =>$this->client?->country,
            "city" =>$this->client?->city,
            "full_address" =>$this->client?->full_address,
            "zip_code" =>$this->client?->zip_code,
            "commercial_register_number" =>$this->client?->commercial_register_number,
            "tax_number" =>$this->client?->tax_number,
            
        ];
    }
}
