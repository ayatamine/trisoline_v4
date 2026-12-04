<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class ApprovedQuotaNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public  $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $quotation)
    {
        $this->title= "dash.just_quota_has_been_approved";
        $this->body= "long_messages.quota_notification.quota_approved" ;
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
        return (new MailMessage)
            ->line('From Trisoline. a client quotation has been approved, you can now follow the quotation updates')
            ->line('Quotation Id: #'.$this->quotation->id)
            ->action('View Quotation', url(route('filament.client.resources.quotas.view',['record'=>$this->quotation->id])))
            ->line('Thank!');
    }
    public function toFirebase($notifiable)
    {
         
           return CloudMessage::new()
            ->withNotification([
                'title' => trans($this->title,['id'=>"TRSQ".date('Y', strtotime($this->quotation->created_at)).$this->quotation->id]),
                'body' => trans($this->body,['id'=>"TRSQ".date('Y', strtotime($this->quotation->created_at)).$this->quotation->id]),
                'original_type' => 'quota',
                'quota_id' => $this->quotation->id,
            ])
            ->withData([
                  'type' => 'quota',
                  'quota_id' => $this->quotation->id,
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
            //
        ];
    }
}
