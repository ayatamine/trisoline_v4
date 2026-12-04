<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class InspectedOrderNotification extends Notification implements ShouldQueue
{
    use Queueable;
    public $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $order)
    {
        $this->title= "dash.order_has_been_updated" ;
        $this->body= "long_messages.order_notification.inspected_order" ;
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
        return (new MailMessage)
        ->line('From Trisoline. Your order Has been inspected successfully , you can check the process from the link below')
        ->line('Order Name: '.$this->order->name)
        ->line('Order Id: #'.$this->order->id)
        ->action('View Order', url(route('filament.client.resources.orders.view',['record'=>$this->order->id])))
        ->line('Thank you for your trust!');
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
                'original_type' => 'order',
                'order_id' => $this->order->id
            ])
            ->withData([
                  'type' => 'order',
                  'order_id' => $this->order->id,
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
            ]);
    }
}
