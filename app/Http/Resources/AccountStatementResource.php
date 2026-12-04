<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccountStatementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $debtor = "0 " ;
        if ($this->type == 'services'  && $this->payment_method == 'deferred') {
            $amount =  $this->amount;
            if(isset($this->services)){
                $amount =0;
                foreach ($this->services as $service) {
                    $amount += $service['amount']; // Fixed: No double addition
                }
            }
            $debtor = round($amount,4);
        }
        $creditor = "0 " ;
        if($this->type == 'order' || $this->type == 'receipt_voucher'){
            $creditor = round($this->amount,4) ;
        }
        
        // Add service amounts if applicable
        if ($this->type == 'services' && $this->payment_method == 'cash') {
            $amount = $this->amount;
            if(isset($this->services)){
                $amount = 0;
                foreach ($this->services as $service) {
                    $amount += $service['amount']; 
                }
            }
            $creditor = round($amount,4);
        }

        return [
            'id' => $this->id,
            'unique_id' => "TRSP".date('Y', strtotime($this->created_at)).$this->id,
            'created_at' => $this->created_at->format('Y-m-d'),
            'type' => $this->type,
            'payment_method' => $this->payment_method,
            'debtor' => $debtor." ". $this->client?->default_currency ?? $this->bank_account_type,
            'creditor' => $creditor." ". $this->client?->default_currency ?? $this->bank_account_type,
            'order_name' => $this->order?->name ?? null,
            'order_id' => $this->order?->id ?? null,
        ];
    }
}
