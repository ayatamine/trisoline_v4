<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\ApnsConfig;
use Kreait\Firebase\Messaging\Aps;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Messaging\AndroidNotification;
class FirebaseChannel
{
    public function send($notifiable, Notification $notification)
    {
        $tokens = (array) $notifiable->routeNotificationForFirebase();

        if ($tokens === [] || ! config('firebase.push_enabled')) {
            return;
        }

        $messaging = app('firebase.messaging');
        
        $baseMessage = $notification->toFirebase($notifiable);
        
        foreach ($tokens as $token) {
            try {
                
                $message = CloudMessage::new()
                    ->withTarget('token', $token)
                    ->withNotification($baseMessage->jsonSerialize()['notification'] ?? [])
                    ->withData($baseMessage->jsonSerialize()['data'] ?? []) 
                    ->withAndroidConfig(AndroidConfig::fromArray([
                      'notification' => [
                        'sound' => 'notification_sound.mp3',
                        'channel_id'=>'notification_id'
                    ],
                    ]))
                    ->withHighestPossiblePriority()
                    ->withApnsConfig(
                            ApnsConfig::fromArray([
                                'payload' => [
                                    'aps' => [
                                        'sound' => 'notification_sound.aiff' ,
                                        'badge' => request()->user()?->unreadNotifications()->count() ?? 1 
                                    ],
                                ],
                            ])
                        
                    );
                   
                $messaging->send($message);
            } catch (\Exception $e) {
                \Log::error($notification::class . " FCM send failed: ".$e->getMessage());
            }
        }
    }
}