<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PreviewOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
    
        $containers_list=[];
        if(isset($this->containers) && count($this->containers))
        {
          foreach ($this->containers as $container) {
                  array_push($containers_list,"".trans('dash.'.$container['type']) .":".  $container['count']."");
          }
        }
        switch ($this->status) {
            case 'pending':
                $status_bg_color = "#17679d";
                break;
            case 'approved':
                $status_bg_color = "#3b82f6";
                break;
            case 'inspected':
            case 'completed':
                $status_bg_color = "#34d399";
                break;
            case 'rejected':
            case 'refunded':
                $status_bg_color = "#ef4444";
                break;
            default:
                $status_bg_color = ""; // Optional: Set a default value if needed
                break;
        }
        return [
            'id' =>$this->id,
            'unique_id' =>"TRSO".date('Y', strtotime($this->created_at)).$this->id,
            'name' =>$this->name,
            'client' =>[
                "id"=> $this->client?->id,
                "name" =>$this->client?->user?->name,
                "email" =>$this->client?->user?->email,
            ],
            'status' =>$this->status,
            'status_bg_color' =>$status_bg_color,
            'payment_status' =>$this->payment_status,
            'expected_delivery_date' =>$this->expected_delivery_date ?? "",
            'real_delivery_date' =>$this->real_delivery_date ?? "",
            'shipping_address' => $this->shippingAddress?->fullAddress ?? "",
            'currency' =>$this->currency->symbol ?? "",
            'exchange_rate' =>$this->exchange_rate ?? "",
            'containers' =>$containers_list,
            'approved_at' =>$this->approved_at ? Carbon::parse($this->approved_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'inspected_at' =>$this->inspected_at ? Carbon::parse($this->inspected_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'completed_at' =>$this->completed_at ? Carbon::parse($this->completed_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'refunded_at' =>$this->refunded_at ? Carbon::parse($this->refunded_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'rejected_at' =>$this->rejected_at ? Carbon::parse($this->rejected_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh'): null,
            'rejection_note' =>$this->rejection_note,
        ];
    }
}
