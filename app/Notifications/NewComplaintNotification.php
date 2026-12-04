<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewComplaintNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public $complaint,public $order_id = null,public $payment_id)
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
        $first_line ="From Trisoline. You have a new complaint on the dashboard".$this->order_id ?: " for order #".$this->order_id .$this->payment_id ?: " for payment #".$this->payment_id;

        $first_line ="Hi admin. A new client complaint has been created and need to be processed";
        $action_line_url ="filament.admin.resources.complaints.view";
        return (new MailMessage)
                ->line($first_line)
                ->line('Complaint Reason: '.$this->complaint->reason)
                ->line('Complaint Id: #'.$this->complaint->id)
                ->action('View Complaint', url(route($action_line_url,['record'=>$this->complaint->id])))
                ->line('Thank you!');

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
