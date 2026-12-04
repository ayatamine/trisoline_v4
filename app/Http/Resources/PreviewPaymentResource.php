<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PreviewPaymentResource extends JsonResource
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
        if(request()->type != "services")
        {
             return [
                'id' =>$this->id,
                "unique_id"=> "TRSP".date('Y', strtotime($this->created_at)).$this->id,
                "destination_bank_account_type"=> $this->client?->default_currency ?? $this->bank_account_type,
                "payment_type"=> $this->type,
                "payment_reason"=> $this->payment_reason ?? "",
                "order"=> isset($this->order) ? $this->order->name : "/",
                "amount"=> $this->amount,
                "status"=> $this->status,
                'status_bg_color' =>$status_bg_color,
                "arrived_at"=> $this->arrived_at ? Carbon::parse($this->arrived_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : "",
                'email' =>$this->client?->user?->email, 
                'address' =>$this->beneficiary_address,
                'created_at' =>$this->created_at ? Carbon::parse($this->created_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : "",
                'transfered_at' =>$this->transfered_at ? Carbon::parse($this->transfered_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : ""

            ];
        }
        $total =0;
        if($this->services)
        {
            foreach ($this->services as $service) {
                $total += $service['amount'];
            }
        }
        return [
                'id' =>$this->id,
                "unique_id"=> "TRSP".date('Y', strtotime($this->created_at)).$this->id,
                "total"=> $total == 0 ? $this->amount." ".$this->client?->default_currency ?? $this->bank_account_type : number_format($total,2,'.','') ." ".$this->client?->default_currency ?? $this->bank_account_type,
                "payment_type"=> $this->type,
                'created_at' =>$this->created_at ? Carbon::parse($this->created_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : null,
                'transfered_at' =>$this->transfered_at ? Carbon::parse($this->transfered_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : null
            ];
    }
} 
