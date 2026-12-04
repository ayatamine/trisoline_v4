<?php

namespace App\Notifications\Imediate;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class UpdatedQuotaNotification extends Notification 
{
    public $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $quotation)
    {
        $this->title= "dash.quotation_has_been_updated" ;
        $this->body= "long_messages.quota_notification.updated_quota" ;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['firebase'];
    }

  

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
        ];
    }
    public function toFirebase($notifiable)
    {
           return CloudMessage::new()
            ->withNotification([
                'title' => trans($this->title),
                'body' => trans($this->body,['id'=>"TRSQ".date('Y', strtotime($this->quotation->created_at)).$this->quotation->id]),
                'quota_id' => $this->quotation->id,
                'original_type' => 'quota'
            ])
            ->withData([
                  'type' => 'quotation',
                  'quotation_id' => $this->quotation->id,
                  'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
            ]);
    }
    
}
