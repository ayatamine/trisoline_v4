<?php

namespace App\Notifications\Imediate;

use Illuminate\Bus\Queueable;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\AndroidNotification;
use Kreait\Firebase\Messaging\ApnsConfig;
use Kreait\Firebase\Messaging\Aps;

class UpdateOrderNotification extends Notification 
{
    public $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $order)
    {
        $this->title= "dash.order_has_been_updated" ;
        $this->body= "long_messages.order_notification.updated_order" ;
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
        
         \Log::debug('Building  message', ['notifiable_id' =>  $notifiable->routeNotificationForFirebase()]);
           return CloudMessage::new()
            ->withNotification([
                'title' => trans($this->title),
                'body' => trans($this->body,['id'=>"TRSO".date('Y', strtotime($this->order->created_at)).$this->order->id]),
                'order_id' => $this->order->id,
                'original_type' => 'order',
                'sound' => 'notification_sound'
            ])
            ->withData([
                  'type' => 'order',
                  'order_id' => $this->order->id,
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                    
            ]) ;
    }

    

}