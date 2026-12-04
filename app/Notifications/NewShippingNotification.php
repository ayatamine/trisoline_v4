<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class   NewShippingNotification extends Notification implements ShouldQueue
{
    use Queueable;

    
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
        return ['mail','database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $first_line = 'From Trisoline. Here is your shipping notification for the order #'.$this->shipping?->order?->id.', you will get notified when we create a shippement for the order, also the discussion is still open';
        $url = route('filament.client.resources.shippings.view',['record'=>$this->id]);

        return (new MailMessage)
            ->line($first_line)
            ->line('Tracking Number: '.$this->shipping?->tracking_number ?? $this->shipping?->id)
            ->line('Order Attached: '.$this->shipping?->order->name)
            ->line('Order Id: #'.$this->shipping?->order->id)
            ->action('View Shipping', url($url))
            ->line('Thanks for your trust!');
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
            'title' => $this->title,
            'body' =>  $this->body,
            'type' => 'shipping',
            'shipping_id' => $this->shipping->id,
            'unique_id' => "TRSS".date('Y', strtotime($this->shipping->created_at)).$this->shipping->id,
            'original_type' => 'shipping'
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
