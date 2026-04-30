<?php

namespace App\Mail;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnroleMail extends Mailable
{
    use Queueable, SerializesModels;
    
    private $data;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmation Mail For Course Enrollment',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'frontend.v2.pages.student.invoice.enrole_email',
            with: [
                'data' => $this->data,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        // Generate PDF from Blade template
        $pdf = Pdf::loadView('frontend.v2.pages.student.invoice.enrole_pdf', ['data' => $this->data])
            ->setOption('font', 'solaimanlipi'); // Use the Bangla font

            $pdf = Pdf::loadView('frontend.v2.pages.student.invoice.enrole_pdf', ['data' => $this->data])
                        ->setPaper('a4')
                        ->setOption('isHtml5ParserEnabled', true)
                        ->setOption('isFontSubsettingEnabled', true)
                        ->setOption('isPhpEnabled', true);

        // Attach the PDF
        return [
            Attachment::fromData(fn () => $pdf->output(), 'invoice.pdf')
                ->withMime('application/pdf'),
        ];
    }
   
}
