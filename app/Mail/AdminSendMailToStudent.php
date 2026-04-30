<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminSendMailToStudent extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $sendMail;
    public function __construct($sendMail)
    {
        $this->sendMail = $sendMail;
       
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Ensiner Educare Replied to your Message regarding "'. $this->sendMail['topic'].'"',
        );
    }
    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'name',with: [
                'sendMail' => $this->sendMail
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];

        // if ($this->image) {
        //     $attachments[] = Attachment::fromData(fn () => file_get_contents($this->image->getPathname()), $this->image->getClientOriginalName())
        //         ->withMime($this->image->getMimeType());
        // }

        if (!empty($this->sendMail['image'])) {
            $attachments[] = Attachment::fromData(fn () => file_get_contents($this->sendMail['image']->getPathname()), $this->sendMail['image']->getClientOriginalName())
                ->withMime($this->sendMail['image']->getMimeType());
        }

        return $attachments;
    }
}
