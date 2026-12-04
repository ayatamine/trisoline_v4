<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class PaymentStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;
    public $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $payment)
    {
        $this->title= "long_messages.payment_notification.updated_payment" ;
        $this->body= "long_messages.order_notification.payment_updated_body".$this->payment->status ;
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
            ->line('An admin has make your payment as '.$this->payment->status)
            ->line('Payment Number: #'.$this->payment->id)
            ->line('Payment Amount:'.$this->payment->amount.' '.$this->payment->bank_account_type)
            ->line('Payment Reason: #'.$this->payment->payment_reason)
            ->line('Status: '.$this->payment->status)
            ->action('View Payment', url(route('filament.client.resources.payments.view',['record'=>$this->payment->id])))
            ->line('Thank for your trust!');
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
            'type' => 'payment',
            'payment_id' => $this->payment->id,
            'unique_id' => "TRSP".date('Y', strtotime($this->payment->created_at)).$this->payment->id,
            'original_type' => 'payment'
        ];
    }

    public function toFirebase($notifiable)
    {
           return CloudMessage::new()
            ->withNotification([
                'title' => trans($this->title),
                'body' => trans($this->body,
                [
                    'id'=>"TRSP".date('Y', strtotime($this->payment->created_at)).$this->payment->id                
                ]),
                'original_type' => 'payment',
                'payment_id' => $this->payment->id,
            ])
            ->withData([
                  'type' => 'payment',
                  'payment_id' => $this->payment->id,
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
            ]);
    }
}
