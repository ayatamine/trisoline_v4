<?php

namespace App\Mail;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewGuestQuotaNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public $quota)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $settings = Setting::first();
        return new Envelope(
            from: new Address(config('mail.from.address'), $settings->app_name),
            subject: 'New Guest Quota Notification from trisoline, check the attached file',
        );
 
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.quota',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $pdf = Pdf::loadView('pdf.quota', ['quota'=>$this->quota,'is_for_email'=>true]);
        $data =['quota'=>$this->quota,'is_for_email'=>true];
        
        return [
            Attachment::fromData(fn()=>$pdf->output(),"quotation_".$this->quota->id.".pdf")
                        ->withMime('application/pdf'),
        ];
    }
}
