<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
        $timeline_status=[
            ['status'=>'pending','date'=>Carbon::createFromDate($this->created_at)->isoFormat('D MMM YYYY, h:mm')],
            ['status'=>'approved','date'=>Carbon::createFromDate($this->approved_at)->isoFormat('D MMM YYYY, h:mm')],
            ['status'=>'inspected','date'=>Carbon::createFromDate($this->inspected_at)->isoFormat('D MMM YYYY, h:mm')],
            ['status'=>'completed','date'=>Carbon::createFromDate($this->completed_at)->isoFormat('D MMM YYYY, h:mm')],
            ['status'=>'rejected','date'=>Carbon::createFromDate($this->rejected_at)->isoFormat('D MMM YYYY, h:mm')],
        ];
                //remove other statuses except rejected
                if($this->status == 'rejected') $timeline_status = array_filter($timeline_status, function($status) {
                    return $status['status'] == 'rejected';
                });
                
                if($this->status == 'completed') $timeline_status = array_filter($timeline_status, function($status) {
                    return $status['status'] != 'rejected';
                });
                
                if($this->status == 'inspected') $timeline_status = array_filter($timeline_status, function($status) {
                    return $status['status'] == 'inspected' || $status['status'] == 'approved' || $status['status'] == 'pending';
                });
                
                if($this->status == 'approved') $timeline_status = array_filter($timeline_status, function($status) {
                    return $status['status'] == 'approved' || $status['status'] == 'pending';
                });
                if($this->status == 'pending') $timeline_status = array_filter($timeline_status, function($status) {
                    return $status['status'] == 'pending';
                });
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
        if($this->discussion == null)
        {
            $discussion_status_message = trans('dash.order_discussion_not_yet_started');
            $discussion = null;
        }
        else 
        {
            if(!$this->discussion?->is_open ) 
            {
                $discussion_status_message = trans('dash.order_discussion_is_closed_now');
                $discussion = null;
            }
            else
            {
                $discussion_status_message = '';
                $discussion = array_map(function($message){
                    return new MessageResource($message);
                }, $this->discussion?->messages->toArray());
            }
        }
        
        if($this->products()->get()){

            $products = $this->products()->get()->map(function ($product){
                return (object) [
                    'id' => $product->id,
                    'thumbnail' => $product->thumbnail,
                    'name' => $product->name,
                    'description' => $product->description,
                    'images' => $product->images,
                    'quantity' => $product->pivot->quantity, 
                    'expected_price' => $product->pivot->price, 
                    'price' => $product->pivot->price,
                    'total' => $product->pivot->quantity * $product->pivot->price, 
                ];
            });
        }
        $total_paid = 0;
        $partitions = $this->payment_partitions;
        if(isset($partitions) && count($partitions))
        {
          foreach ($partitions as $partition) {
              if($partition['status'] == 'paid') $total_paid+= $partition['amount'];
          }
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
            
            // 'payments'=>$this->payments->map(function ($payment) use ($total_paid){
                
            //     return (object) [
            //         'id' => $payment->id,
            //         'unique_id' => "TRSP".date('Y', strtotime($payment->created_at)).$payment->id,
            //         'amount' => $payment->amount ." ". $payment->bank_account_type, 
            //         'status' => $payment->status,
            //         'created_at' => \Carbon\Carbon::createFromDate($payment?->created_at)->isoFormat('Y-m-d, HH:mm','Asia/Riyadh'),
            //         'transfered_at' => \Carbon\Carbon::createFromDate($payment?->transfered_at)->isoFormat('Y-m-d, HH:mm','Asia/Riyadh'),
            //     ];
            // }),
            'commission_percentage' => $this->commission_percentage,
            'order_total_amount' => round($this->orderTotalAmount(), 4)." ".trans('dash.'.Str::lower($this->currency?->symbol)),
            'paid_amount' => round($total_paid, 4)." ".trans('dash.'.Str::lower($this->currency?->symbol)),
            'rest_amount' => round($this->orderTotalAmount() - $total_paid, 4)." ".trans('dash.'.Str::lower($this->currency?->symbol)),
            'payment_partitions' => $this->payment_partitions,
            'status' =>$timeline_status,
            'status_bg_color' =>$status_bg_color,
            'payment_status' =>$this->payment_status,
            'expected_delivery_date' =>$this->expected_delivery_date,
            'real_delivery_date' =>$this->real_delivery_date,
            'shipping_address' => $this->shippingAddress?->fullAddress,
            'currency' =>$this->currency?->symbol,
            'exchange_rate' =>$this->exchange_rate,
            'containers' =>$containers_list,
            'approved_at' =>$this->approved_at ? Carbon::parse($this->approved_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'inspected_at' =>$this->inspected_at ? Carbon::parse($this->inspected_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'completed_at' =>$this->completed_at ? Carbon::parse($this->completed_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'refunded_at' =>$this->refunded_at ? Carbon::parse($this->refunded_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh') : null,
            'rejected_at' =>$this->rejected_at ? Carbon::parse($this->rejected_at)->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh'): null,
            'rejection_note' =>$this->rejection_note,
            'products' => isset($products) ? (ProductResource::collection($products))->resolve() : [],
            // 'payments' => $this->payments ? PreviewPaymentResource::collection($this->payments) : [],
            'files' => $this->files ?$this->files->pluck('file')->map(function ($file){
                return Storage::url($file);
            })
             : [],
            'discussion_status_message' => $discussion_status_message,
            'discussion' => $discussion,
            'was_added_by_client' => $this->was_added_by_client,
        ];
    }
}
