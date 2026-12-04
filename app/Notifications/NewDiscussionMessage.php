<?php

namespace App\Notifications;

use App\Models\User;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class NewDiscussionMessage extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected $message,
        protected $discussion
    ) {}

    public function via($notifiable): array
    {
        return ['database', 'broadcast',"mail"];
    }

    public function toDatabase($notifiable): array
    {
        $sender = User::find($this->message->sender_id);
        $is_client = $sender ? $sender->is_admin == false : false;
        $url = $this->discussion->discussable_type == Order::class ? 'orders' : 'quotas';
        $original_type = $this->discussion->discussable_type == Order::class ? 'order' : 'quota';

        return [
            'title' => trans('dash.new_message_discussion'),
            'message' => $this->message->content,
            'sender_name' => $sender->name,
            'url' => $is_client 
                ? route('filament.admin.resources.'.$url.'.view', ['record' => $this->discussion->discussable_id])
                : route('filament.client.resources.'.$url.'.view', ['record' => $this->discussion->discussable_id]),
            'icon' => 'heroicon-o-chat-bubble-left-right',
            'iconColor' => 'primary',
            'body' => '',
            'duration' => 5000, // Show for 5 seconds
            'status' => 'success',
            'original_type' => $original_type,
            $original_type . '_id' => $original_type
        ];
    }
    public function toMail(object $notifiable): MailMessage
    {
        $sender = User::find($this->message->sender_id);
        $is_client = $sender ? $sender->is_admin == false : false;
        $url = $this->discussion->discussable_type == Order::class ? 'orders' : 'quotas';

        $first_line =trans('dash.new_message_discussion');
        $action_line_url =route('filament.client.resources.'.$url.'.view', ['record' => $this->discussion->discussable_id]);
        if($is_client)
        {
            $action_line_url = route('filament.admin.resources.'.$url.'.view', ['record' => $this->discussion->discussable_id]);
        }
            return (new MailMessage)
                    ->line($first_line)
                    ->line($url == "orders" ? 'Order Id: #'.$this->discussion->discussable_id : 'Quotation Id: #'.$this->discussion->discussable_id)
                    ->action('View', url($action_line_url ))
                    ->line('Thank you for your trust!');

    }
    public function toBroadcast($notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}