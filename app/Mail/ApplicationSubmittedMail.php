<?php

namespace App\Mail;

use App\Models\Application;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    protected $pdf;

    /**
     * Create a new message instance.
     */
    public function __construct(Application $application)
    {
        $this->application = $application;

        
        $this->pdf = Pdf::loadView('applications.pdf', [
            'application' => $application
        ]);
    }

    /**
     * Get the message envelope (subject, to, etc.)
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Application Submitted',
        );
    }

    /**
     * Get the message content definition (view + data)
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.application_info', 
            with: [
                'application' => $this->application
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
        $attachments = [];

      
        $attachments[] = Attachment::fromData(fn () => $this->pdf->output(), 'application_info.pdf');

        
        foreach ($this->application->files as $file) {
            $attachments[] = Attachment::fromPath(
                storage_path('app/public/' . $file->file_path)
            );
        }

        return $attachments;
    }
}
