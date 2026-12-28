<?php

namespace App\Mail;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GenericNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $emailSubject;
    public string $bodyContent;
    public string $firmName;
    public ?string $logoUrl;
    public string $crmUrl;
    public string $introText;
    public string $closingText;
    public array $detailRows;

    /**
     * Create a new message instance.
     */
    public function __construct(string $subject, string $bodyContent, ?string $firmName = null)
    {
        $this->emailSubject = $subject;
        $this->bodyContent = $bodyContent;
        $this->detailRows = [];
        $introLines = [];
        $closingLines = [];
        $inDetails = false;
        foreach (preg_split('/\R/', $bodyContent) as $line) {
            if (preg_match('/^\s*[-•]\s*(.+)$/u', $line, $match)) {
                $inDetails = true;
                $detail = trim($match[1]);
                $separator = strpos($detail, ':');
                $this->detailRows[] = $separator === false
                    ? ['label' => 'Detail', 'value' => $detail]
                    : ['label' => trim(substr($detail, 0, $separator)), 'value' => trim(substr($detail, $separator + 1))];
            } elseif ($inDetails && trim($line) === '') {
                $closingLines[] = $line;
            } elseif ($inDetails) {
                $closingLines[] = $line;
            } else {
                $introLines[] = $line;
            }
        }
        $this->introText = trim(implode("\n", $introLines));
        $this->closingText = trim(implode("\n", $closingLines));

        // Resolve company name from DB settings
        if (empty($firmName) || in_array($firmName, ['Tour CRM', 'Insurance CRM', 'CRM', 'Laravel'])) {
            $dbName = Setting::where('key', 'company_name')->value('value')
                ?: Setting::where('key', 'mail_from_name')->value('value');

            $this->firmName = $dbName ?: 'Fablead Developers Technolab';
        } else {
            $this->firmName = $firmName;
        }

        $logoPath = (string) (Setting::where('key', 'company_logo_path')->value('value') ?: '');
        if ($logoPath !== '' && \Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath)) {
            $version = \Illuminate\Support\Facades\Storage::disk('public')->lastModified($logoPath);
            $this->logoUrl = route('profile.company_logo.image') . '?v=' . $version;
        } else {
            $this->logoUrl = asset('images/template/crmfavicon.png');
        }
        $this->crmUrl = rtrim((string) config('app.url'), '/') . '/dashboard';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->emailSubject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.generic-notification',
            with: [
                'emailSubject' => $this->emailSubject,
                'bodyContent'  => $this->bodyContent,
                'introText' => $this->introText,
                'closingText' => $this->closingText,
                'detailRows' => $this->detailRows,
                'firmName'     => $this->firmName,
                'logoUrl'      => $this->logoUrl,
                'crmUrl'       => $this->crmUrl,
            ],
        );
    }
}
