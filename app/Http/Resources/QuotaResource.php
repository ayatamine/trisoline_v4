<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class QuotaResource extends JsonResource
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
            ['status'=>'pending','date'=>$this->created_at ? Carbon::parse($this->created_at)->isoFormat('D MMM YYYY, h:mm A') : null],
            ['status'=>'processing','date'=>$this->processing_at ? Carbon::parse($this->processing_at)->isoFormat('D MMM YYYY, h:mm A') : null],
            ['status'=>'processed','date'=>$this->processed_at ? Carbon::parse($this->processed_at)->isoFormat('D MMM YYYY, h:mm A') : null],
            ['status'=>'rejected','date'=>$this->rejected_at ? Carbon::parse($this->rejected_at)->isoFormat('D MMM YYYY, h:mm A') : null],
        ];
        
        if($this->status == 'rejected') $timeline_status = array_filter($timeline_status, function($status) {
            return $status['status'] == 'rejected';
        });
        
        if($this->status == 'processed') $timeline_status = array_filter($timeline_status, function($status) {
            return $status['status'] != 'rejected';
        });
        
        if($this->status == 'processing') $timeline_status = array_filter($timeline_status, function($status) {
            return $status['status'] == 'processing' || $status['status'] == 'pending';
        });
        
        if($this->status == 'pending') $timeline_status = array_filter($timeline_status, function($status) {
            return $status['status'] == 'pending';
        });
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
                    return [
                        'sender_id' => $message['sender_id'],
                        'receiver_id' => $message['receiver_id'],
                        'content' => $message['content'],
                        'attachments' =>$message['attachments'] ? array_map(function($attachment){
                                return Storage::url($attachment);
                        },$message['attachments']) : [],
                        // 'created_at' => \Carbon\Carbon::parse($message['created_at'])->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh'),
                    ];
                }, $this->discussion?->messages->toArray());
            }
        }
        if($this->products()->get()){

        
        $products = $this->products()->get()->map(function ($product) {
            return (object) [
                'id' => $product->id,
                'thumbnail' => $product->thumbnail,
                'name' => $product->name,
                'description' => $product->description,
                'images' => $product->images,
                'quantity' => $product->pivot->quantity, 
                'expected_price' => $product->pivot->expected_price, 
                'price' => $product->pivot->expected_price,
                'total' => round($product->pivot->quantity * $product->pivot->expected_price,4), 
            ];
        });
        }
        return [
            'id' =>$this->id,
            'unique_id' =>"TRSQ".date('Y', strtotime($this->created_at)).$this->id,
            'name' =>$this->business_name ?? "",
            'legal_representative_name' =>$this->legal_representative_name ?? "",
            'country' =>$this->country ?? "",
            'address' =>$this->full_address ?? "",
            'phone_number' =>$this->phone_number ?? "",
            'email' =>$this->email ?? "",
            'commercial_register_number' =>$this->commercial_register_number ?? "",
            'tax_number' =>$this->tax_number ?? "",
            'currency' =>$this->currency ?? "",
            'service_type' =>$this->service_type ?? "",
            'status' =>  $timeline_status,
            'status_bg_color' =>  $status_bg_color,
            'created_at' =>$this->created_at ? Carbon::parse($this->created_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : null,
            'containers' =>$containers_list,
            // 'completed_at' =>$this->completed_at,
            // 'refuned_at' =>$this->refuned_at,
            // 'rejected_at' =>$this->rejected_at,
            'rejection_note' =>$this->rejection_note ?? "",
            'products' => isset($products) ? (ProductResource::collection($products))->resolve() : [],
            'files' => $this->files ?$this->files->pluck('file')->map(function ($file){
                return Storage::url($file);
            })
             : [],
            'discussion_status_message' => $discussion_status_message,
            'discussion' => $discussion,
            'was_added_by_client' => $this->was_added_by_client ?? false,
        ];
    }
}

