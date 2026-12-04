<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PreviewQuotaResource extends JsonResource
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
            case 'processing':
                $status_bg_color = "#3b82f6";
                break;
            case 'processed':
                $status_bg_color = "#34d399";
                break;
            case 'rejected':
                $status_bg_color = "#ef4444";
                break;
            default:
                $status_bg_color = ""; // Optional: Set a default value if needed
                break;
        }
        return [
            'id' =>$this->id,
            'unique_id' =>"TRSQ".date('Y', strtotime($this->created_at)).$this->id,
            'name' =>$this->business_name ?? "",
            'legal_representative_name' =>$this->legal_representative_name ?? "",
            'country' =>$this->country ?? "",
            'address' =>$this->full_address ?? "",
            'available_budget' =>$this->available_budget ?? "",
            'currency' =>$this->currency ?? "",
            'service_type' =>$this->service_type ?? "",
            'status' =>$this->status ?? "",
            'status_bg_color' =>$status_bg_color,
            'created_at' =>$this->created_at ? Carbon::parse($this->created_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : null,
            'containers' =>$containers_list,
        ];
    }
}

