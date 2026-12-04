<?php

namespace App\Notifications;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ApprovedOrderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public $order)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $first_line = "From Trisoline. {$this->order->client?->user?->name} has approved the order, you can now follow the order updates from the order details page";
        $url = route('filament.admin.resources.orders.view',['record'=>$this->order->id]);
        if($notifiable->id == $this->order->client?->user?->id) 
        {
          $first_line ='From Trisoline. Your order has been approved, you can now complete discussion from order details page';  
          $url = route('filament.client.resources.orders.view',['record'=>$this->order->id]);
        } 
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
            //
        ];
    }
}
