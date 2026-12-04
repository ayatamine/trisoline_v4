<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class NewOrderNotification extends Notification implements ShouldQueue
{
    use Queueable;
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
        return ['mail','database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $first_line ="From Trisoline. Your order has been created, We will try to process your order as soon as possible";
        $action_line_url ="filament.client.resources.orders.view";
        if($this->for_admins)
        {
            $first_line ="Hi admin. A new client order has been created and need to be processed";
            $action_line_url ="filament.admin.resources.orders.view";
        }
        return (new MailMessage)
                ->line($first_line)
                ->line('Order Name: '.$this->order->name)
                ->line('Order Id: #'.$this->order->id)
                ->action('View Order', url(route($action_line_url,['record'=>$this->order->id])))
                ->line('Thank you for your trust!');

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
            'title' => $this->title,
            'body' =>  $this->body,
            'type' => 'order',
            'order_id' => $this->order->id,
            'unique_id' => "TRSO".date('Y', strtotime($this->order->created_at)).$this->order->id,
                'original_type' => 'order'
        ];
    }
    
}
