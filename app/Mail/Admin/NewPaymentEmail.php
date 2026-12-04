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

class NewPaymentEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public $payment)
    {
        //
    }

    /**
     * Get the message envelope.
     */

     public function build()
     {
         return $this->markdown('emails.admin.new_payment_email')
                     ->subject(trans('dash.quotation_has_been_created'));
     }
 
    public function envelope(): Envelope
    {
        $settings = Setting::first();
        return new Envelope(
            from: new Address(config('mail.from.address'), $settings->app_name),
            subject: 'New Payment Notification',
        );
    }
    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.admin.new_payment_email',
            with:[
                'payment_id' => $this->payment->id,
                'client_name' => $this->payment->client?->user?->name,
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

