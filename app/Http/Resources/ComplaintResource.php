<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class ComplaintResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        switch ($this->status) {
            case 'open':
                $status_bg_color = "#17679d";
                break;
            case 'under_review':
                $status_bg_color = "#3b82f6";
                break;
            case 'resolved':
                $status_bg_color = "#34d399";
                break;
            case 'closed':
                $status_bg_color = "#ef4444";
                break;
            default:
                $status_bg_color = ""; // Optional: Set a default value if needed
                break;
        }
        

        return [
            'id' => $this->id,
            'unique_id' => "TRSC".date('Y', strtotime($this->created_at)).$this->id,
            'order_id' => $this->order_id,
            'reason' => $this->reason,
            'content' => $this->content,
            'status' => trans('dash.' . $this->status),
            'status_bg_color' => $status_bg_color,
            'resolution_summary' => $this->resolution_summary,
            'documents' =>isset($this->documents) ? array_map(function ($document) {
                return Storage::url($document);
            }, $this->documents) : [],
            'created_at' =>$this->created_at ?  Carbon::parse($this->created_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : null,
            'updated_at' =>$this->updated_at ?  Carbon::parse($this->updated_at)->isoFormat('D MMM YYYY','Asia/Riyadh') : null,
            'order' => $this->order?->name,
            'payment' => $this->payment?->id,
            // 'user' => [
            //     'name' => $this->user?->name,
            //     'email' => $this->user?->email,
            // ],
        ];
    }
}
