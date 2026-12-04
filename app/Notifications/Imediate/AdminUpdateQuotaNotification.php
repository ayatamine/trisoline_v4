<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class AdminUpdateQuotaNotification extends Notification 
{
    use Queueable;
    public $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $quota,public $status=null)
    {
        $this->title= "dash.quotation_has_been_updated" ;
        switch($this->status){
            case 'processing':
                $this->body = 'long_messages.quota_notification.processing_line';
                break;
            case 'processed':
                $this->body = 'long_messages.quota_notification.processed_line';
                break;
            default:
                $this->body = 'long_messages.quota_notification.updated_quota';
        }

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

    public function toFirebase($notifiable)
    {
    
     
           return CloudMessage::new()
            ->withNotification([
                'title' => trans($this->title),
                'body' => trans($this->body,['id'=>"TRSQ".date('Y', strtotime($this->quota->created_at)).$this->quota->id]),
                'original_type' => 'quota',
                'quota_id' => $this->quota->id
            ])
            ->withData([
                  'type' => 'quota',
                  'quota_id' => $this->quota->id,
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

        ]; 
    }

}