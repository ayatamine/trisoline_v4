<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServicesPaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        switch ($this->status) {
            case 'pending':
                $status_bg_color = "#17679d";
                break;
            case 'approved':
                $status_bg_color = "#3b82f6";
                break;
            case 'received':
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
        $total =0;
        foreach ($this->services as $service) {
            $total += $service['amount'];
        }
        return [
            'id' =>$this->id,
            "unique_id"=> "TRSP".date('Y', strtotime($this->created_at)).$this->id,          
            "total"=> $total == 0 ? $this->amount : number_format($total,2,'.','') ." ".$this->bank_account_type,
            'status_bg_color' =>$status_bg_color,
            'created_at' =>$this->created_at ? Carbon::parse($this->created_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : null,
            'transfered_at' =>$this->transfered_at ? Carbon::parse($this->transfered_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : null,
            'note' =>$this->note,
            'documents' =>$this->documents ?array_map(function($document){
                return url($document);
            },array: $this->documents) : [],
            'services' =>$this->services,

        ];

    }
}
