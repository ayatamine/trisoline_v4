<?php

namespace App\Notifications\Imediate;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class NewOrderNotification extends Notification 
{

    public $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $order,public $for_admins=false)
    {
        $this->title= "dash.order_has_been_created" ;
        $this->body= "long_messages.order_notification.order_created" ;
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


  
    public function toFirebase($notifiable)
    {
           return CloudMessage::new()
            ->withNotification([
                'title' => trans($this->title),
                'body' => trans($this->body,['id'=>"TRSO".date('Y', strtotime($this->order->created_at)).$this->order->id]),
                'original_type' => 'order',
                'order_id' => $this->order->id
            ])
            ->withData([
                  'type' => 'order',
                  'order_id' => $this->order->id,
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
            ]);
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
    
}
