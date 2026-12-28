<?php

namespace App\Mail;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $ticket;
    public string $firmName;
    public ?string $logoPath;

    /**
     * Create a new message instance.
     */
    public function __construct($ticket)
    {
        $this->ticket = $ticket;
        $this->firmName = (string) (Setting::where('key', 'company_name')->value('value') ?: config('app.name', 'Fablead CRM'));
        $logoPath = (string) (Setting::where('key', 'company_logo_path')->value('value') ?: '');
        $this->logoPath = $logoPath !== '' && \Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath)
            ? \Illuminate\Support\Facades\Storage::disk('public')->path($logoPath)
            : (file_exists(public_path('images/template/crmfavicon.png')) ? public_path('images/template/crmfavicon.png') : null);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Support Ticket ' . ($this->ticket->name ?? 'Created'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-created',
            with: ['firmName' => $this->firmName, 'logoPath' => $this->logoPath],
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
