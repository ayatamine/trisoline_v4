<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'sender_id' => $this['sender_id'],
            'receiver_id' => $this['receiver_id'],
            'content' => $this['content'],
            'attachments' =>isset($this['attachments']) ? array_map(function($attachment){
                    return Storage::url($attachment);
            },$this['attachments']) : [],
            // 'created_at' => \Carbon\Carbon::createFromDate($message['created_at'])->isoFormat('ddd,D MMM YYYY, HH:mm','Asia/Riyadh'),
        ];
    }
}
