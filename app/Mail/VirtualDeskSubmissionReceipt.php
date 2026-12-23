<?php

namespace App\Mail;

use App\Models\VirtualDeskRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VirtualDeskSubmissionReceipt extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public VirtualDeskRequest $deskRequest) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Constancia de recepción de expediente '.$this->deskRequest->code,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.virtual-desk-submission',
            with: ['deskRequest' => $this->deskRequest],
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
