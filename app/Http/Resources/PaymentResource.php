<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if($this->type == "services")
        {
            $total =0;
            if(isset($this->services))
            {
                foreach ($this->services as $service) {
                    $total += $service['amount'];
                }
            }
            return [
                "id"=> $this->id,          
                "total"=> $total == 0 ? $this->amount." ".$this->client?->default_currency ?? $this->bank_account_type : number_format($total,2,'.','')." ".$this->client?->default_currency ?? $this->bank_account_type,
                'created_at' =>$this->created_at ? Carbon::parse($this->created_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
                'transfered_at' =>$this->transfered_at ? Carbon::parse($this->transfered_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
                'note' =>$this->note,
                'documents' =>$this->documents ?array_map(function($document){
                    return Storage::url($document);
                },array: $this->documents) : [],
                'services' =>$this->services ?? [],
                'created_at' =>$this->created_at ? Carbon::parse($this->created_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
                'transfered_at' =>$this->transfered_at ? Carbon::parse($this->transfered_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
    
            ];  
        }
        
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
                $status_bg_color = ""; // Optional: Set a default value if needed33
                break;
        }

        return [
            'id' =>$this->id,
            'unique_id' =>"TRSP".date('Y', strtotime($this->created_at)).$this->id,
            "destination_bank_account_type"=> $this->client?->default_currency ?? $this->bank_account_type,
            "payment_type"=> $this->type,
            'email' =>$this->client?->user?->email,
            'address' =>$this->beneficiary_address ?? "",
            // 'bank_name' =>$this->bank_name,
            // 'swift_code' =>$this->swift_code,
            // 'account_number' =>$this->account_number,
            'amount' =>$this->amount,
            'status' =>$this->status,
            'status_bg_color' =>$status_bg_color,
            'created_at' =>$this->created_at ? Carbon::parse($this->created_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'transfered_at' =>$this->transfered_at ? Carbon::parse($this->transfered_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            "arrived_at"=>$this->arrived_at ? Carbon::parse($this->arrived_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'received_at' =>$this->received_at ? Carbon::parse($this->received_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'rejected_at' =>$this->rejected_at ? Carbon::parse($this->rejected_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'rejection_note' =>$this->rejection_note ?? "",
            'payment_reason' =>$this->payment_reason ?? "",
            'note' =>$this->note ?? "",
            'documents' =>$this->documents ?array_map(function($document){
                return $document ? Storage::url($document) : null;
            },array: $this->documents) : [],
            'services' =>$this->services ?? [],


        ];

    }
}
