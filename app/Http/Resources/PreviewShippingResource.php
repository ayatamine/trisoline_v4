<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PreviewShippingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        

        return [
            'id' =>$this->id,
            'unique_id' =>"TRSS".date('Y', strtotime($this->created_at)).$this->id,
            'tracking_number' => $this->tracking_number,
            'start_date' => $this->start_date ? Carbon::parse($this->start_date)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'delivery_duration' => $this->delivery_duration .''. trans_choice('dash.day',$this->delivery_duration > 10 ? 2 : 1),
            'arrival_port' => $this->arrival_port,
            'departure_port' => $this->departure_port,
            'note' => $this->note,
            'created_at' =>$this->created_at ? Carbon::parse($this->created_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : null,
            'updated_at' =>$this->updated_at ? Carbon::parse($this->updated_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : null,
        ];
    }
}
