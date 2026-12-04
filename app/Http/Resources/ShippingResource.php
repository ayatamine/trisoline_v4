<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class ShippingResource extends JsonResource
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
            'start_date' =>  Carbon::parse($this->start_date)->isoFormat('ll'),
            'arrival_date' =>  Carbon::parse($this->arrival_date)->isoFormat('ll'),
            'delivery_duration' => $this->start_date->diffInDays($this->arrival_date),
            'status' =>  (now() < $this->start_date->addDays($this->delivery_duration)) ?  trans('dash.on_way') :    trans('dash.arrived'),
            'departure_port' => $this->departure_port,
            'arrival_port' => $this->arrival_port,
            'order_id' => $this->order_id,
            'containers_count' => count($this->containers),
            'total_loading_weight' => $this->containers->sum('load_weight'),
            'updated_at' => Carbon::parse($this->updated_at)->isoFormat('D MMM YYYY','Asia/Riyadh'),
            'containers' => ContainerResource::collection($this->containers),
            'note' => $this->note,
            'attachments' => $this->attachments? array_map(function ($attachment) {
                return Storage::url($attachment);
            },$this->attachments) : []
        ]; 
    }
}


