<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use NotificationChannels\Fcm\FcmChannel;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotification;

class FlutterNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function via($notifiable)
    {
        return [FcmChannel::class];
    }

    public function toFCM($notifiable)
    {
        
        // return (new FCMMessage())
        //     ->notification([
        //         'title' => $this->data['title'],
        //         'body' => $this->data['body'],
        //     ])
        //     ->data([
        //         'type' => $this->data['type'],
        //         'id' => $this->data['id'] ?? null,
        //         'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
        //     ]);
        \Log::debug('Building FCM message', ['notifiable_id' =>  $notifiable->device_token]);
  
            return (new FcmMessage(notification: new FcmNotification(
                title: $this->data['title'],
                body: $this->data['body'],
                image: ''
            )))
            ->data([ 'type' => $this->data['type'] ?? null,
                'id' => $this->data['id'] ?? null,
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK'])
            ->custom([
                'android' => [
                    'notification' => [
                        'color' => '#0A0A0A',
                        'sound' => 'default',
                    ],
                    'fcm_options' => [
                        'analytics_label' => 'analytics',
                    ],
                ],
                'apns' => [
                    'payload' => [
                        'aps' => [
                            'sound' => 'default'
                        ],
                    ],
                    'fcm_options' => [
                        'analytics_label' => 'analytics',
                    ],
                ],
            ]);
    
    }

    public function toArray($notifiable)
    {
        return [
            'title' => $this->data['title'],
            'body' => $this->data['body'],
            'type' => $this->data['type'],
            'id' => $this->data['id'] ?? null,
        ];
    }
}