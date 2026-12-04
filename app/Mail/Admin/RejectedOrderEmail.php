<?php

namespace App\Mail\Admin;

use Illuminate\Mail\Mailables\Attachment;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class RejectedOrderEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public $order)
    {
        //
    }

    /**
     * Get the message envelope.
     */

     public function build()
     {
         return $this->markdown('emails.admin.rejected_order')
                     ->subject(trans('dash.order_has_been_created'));
     }
 
    public function envelope(): Envelope
    {
        $settings = Setting::first();
        return new Envelope(
            from: new Address(config('mail.from.address'), $settings->app_name),
            subject: 'Rejected Order Notification',
        );
    }
    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.admin.rejected_order',
            with:[
                'order_id' => $this->order->id,
                'client_name' => $this->order->client?->user?->name,
            ]
        );
    }
    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

