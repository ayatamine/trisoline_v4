<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class NewQuotaNotification extends Notification implements ShouldQueue
{
    use Queueable;
    public $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $quotation)
    {
        $this->title= "dash.quota_has_been_created" ;
        $this->body= "long_messages.quota_notification.quota_created" ;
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
                ->line('From Trisoline. Your Quotation has been created, We will try to process your quotation as soon as possible')
                ->line('quotation Id: #'.$this->quotation->id)
                ->action('View', url(route('filament.client.resources.quotas.view',['record'=>$this->quotation->id])))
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
            'type' => 'quota',
            'quota_id' => $this->quotation->id,
            'unique_id' => "TRSQ".date('Y', strtotime($this->quotation->created_at)).$this->quotation->id,
            'original_type' => 'quota'
        ];
    }
    public function toFirebase($notifiable)
    {
         
           return CloudMessage::new()
            ->withNotification([
                'title' => trans($this->title),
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
    
}
