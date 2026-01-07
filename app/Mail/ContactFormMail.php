<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public array $formData
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subjectMap = [
            'projet' => 'Nouveau Projet',
            'devis' => 'Demande de Devis',
            'collaboration' => 'Proposition de Collaboration',
            'autre' => 'Autre Demande',
        ];

        $subjectText = $subjectMap[$this->formData['subject']] ?? 'Contact';

        return new Envelope(
            subject: "Portfolio - {$subjectText} - {$this->formData['name']}",
            replyTo: [$this->formData['email']],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
