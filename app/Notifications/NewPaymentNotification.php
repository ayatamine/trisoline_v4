<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Kreait\Firebase\Messaging\CloudMessage;
use Illuminate\Notifications\Messages\MailMessage;

class NewPaymentNotification extends Notification implements ShouldQueue
{
    use Queueable;
    public $title;
    public $body;
    /**
     * Create a new notification instance.
     */
    public function __construct(public $payment,public $for_admins = false)
    {
        $this->title= "long_messages.order_notification.new_payment" ;
        $this->body= "long_messages.order_notification.payment_submitted" ;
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
        $first_line ="From Trisoline. Your Payment has been submitted, We will try to process it as soon as possible";
        $action_line_url ="filament.client.resources.payments.view";
        if($this->for_admins)
        {
            $first_line ="Hi admin. A new Payment has been submitted and need to be processed";
            $action_line_url ="filament.admin.resources.payments.view";
        }
        return (new MailMessage)
                ->line($first_line)
                ->line('Payment Id: #'.$this->payment->id)
                ->action('View', url(route($action_line_url,['record'=>$this->payment->id])))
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
                'title' => trans($this->title,['id'=>"TRSP".date('Y', strtotime($this->payment->created_at)).$this->payment->id]),
                'body' => trans($this->body,['id'=>"TRSP".date('Y', strtotime($this->payment->created_at)).$this->payment->id]),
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
