<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class ShippedOrderNotification extends Notification implements ShouldQueue
{
    use Queueable;
    public $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $order)
    {
        $this->title= "dash.order_completed" ;
        $this->body= "long_messages.order_notification.order_shipped" ;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail','firebase','database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $first_line = 'From Trisoline. Your order has been shipped, you will get notified when we create a shippement for the order, also the discussion is still open';
        $url = route('filament.client.resources.orders.view',['record'=>$this->order->id]);

        return (new MailMessage)
            ->line($first_line)
            ->line('Order Name: '.$this->order->name)
            ->line('Order Id: #'.$this->order->id)
            ->action('View Order', url($url))
            ->line('Thanks for your trust!');
    }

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
            'type' => 'order',
            'order_id' => $this->order->id,
            'unique_id' => "TRSO".date('Y', strtotime($this->order->created_at)).$this->order->id,
            'original_type' => 'order'
        ];
    }
    public function toFirebase($notifiable)
    {
           return CloudMessage::new()
            ->withNotification([
                'title' => trans($this->title),
                'body' => trans($this->body,['id'=>"TRSO".date('Y', strtotime($this->order->created_at)).$this->order->id]),
                'order_id' => $this->order->id,
                'original_type' => 'order'
            ])
            ->withData([
                  'type' => 'order',
                  'order_id' => $this->order->id,
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
            ]);
    }
}
