<?php

namespace App\Notifications\Imediate;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class NewPaymentNotification extends Notification 
{

    public $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $payment,public $for_admins = false)
    {
        $this->title= "long_messages.order_notification.new_payment" ;
        $this->body= "long_messages.order_notification.payment_submitted" ;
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
                'title' => trans($this->title,['id'=>"TRSP".date('Y', strtotime($this->payment->created_at)).$this->payment->id]),
                'body' => trans($this->body,['id'=>"TRSP".date('Y', strtotime($this->payment->created_at)).$this->payment->id]),
                'original_type' => 'payment',
                'payment_id' => $this->payment->id,
            ])
            ->withData([
                  'type' => 'payment',
                  'payment_id' => $this->payment->id,
                  'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
            ]);
    }
    
}
