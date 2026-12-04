<?php

namespace App\Notifications\Imediate;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class   NewShippingNotification extends Notification 
{

    
    public $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $shipping)
    {
        $this->title= "long_messages.shipping_notification.new_shipping" ;
        $this->body= "long_messages.shipping_notification.shipping_created" ;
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
                'body' => trans($this->body,['id'=>"TRSS".date('Y', strtotime($this->shipping->created_at)).$this->shipping->id])      ,
                'original_type' => 'shipping',
                'shipping_id' => $this->shipping->id,
            ])
            ->withData([
                  'type' => 'order',
                  'shipping_id' => $this->shipping->id,
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
            ]);
    }
}
