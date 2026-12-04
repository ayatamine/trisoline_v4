<?php

namespace App\Notifications\Imediate;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class UpdateComplaintNotification extends Notification 
{

    public $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $complaint,public $message)
    {
        $this->title= "dash.complaint_has_been_updated" ;
        $this->body= "long_messages.complaint_notification.complaint_updated" ;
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
                'body' => trans($this->body,['id'=>"TRSC".date('Y', strtotime($this->complaint->created_at)).$this->complaint->id]),
                'complaint_id' => $this->complaint->id,
                'original_type' => 'complaint'
                
            ])
            ->withData([
                  'type' => 'complaint',
                  'complaint_id' => $this->complaint->id,
                 'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
            ]);
    }

}