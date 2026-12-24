<?php

namespace App\Mail;

use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class EnquiryReceived extends Mailable
{
    private const LONG = ['message', 'biggest_task'];

    private const LABELS = [
        'message' => 'Message',
        'biggest_task' => 'Biggest time-consuming task',
        'booking_date' => 'Call date',
        'booking_time' => 'Call time',
        'tool_name' => 'Tool',
        'portfolio' => 'Portfolio or LinkedIn',
        'privacy_agree' => 'Privacy policy',
    ];

    /**
     * @param  array<string, mixed>  $details
     */
    public function __construct(public string $formName, public array $details, private ?UploadedFile $cv = null) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [$this->details['email']],
            subject: "SaveHours: {$this->formName}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.enquiry-received',
            text: 'mail.enquiry-received-text',
            with: ['heading' => $this->heading(), 'rows' => $this->rows(), 'long' => $this->longAnswers(), 'hasCv' => $this->cv !== null],
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return $this->cv
            ? [Attachment::fromPath($this->cv->getRealPath())
                ->as($this->safeFileName())
                ->withMime($this->cv->getMimeType())]
            : [];
    }

    private function heading(): string
    {
        return match (true) {
            $this->formName === 'Newsletter' => 'New newsletter subscriber',
            $this->formName === 'Contact' => 'New contact message',
            $this->formName === 'Strategy Call Booking' => 'New call booking request',
            $this->formName === 'Integration Request' => 'New integration request',
            str_starts_with($this->formName, 'Job Application: ') => 'New application: '.substr($this->formName, 17),
            default => 'New waiting list sign-up: '.str_replace('Product: ', '', $this->formName),
        };
    }

    /**
     * Short answers as label => value, ready to read.
     *
     * @return array<string, string>
     */
    private function rows(): array
    {
        $rows = [];

        foreach (Arr::except(['name' => null, 'email' => null, ...$this->details], self::LONG) as $field => $value) {
            if (blank($value)) {
                continue;
            }

            $label = self::LABELS[$field] ?? ucfirst(str_replace('_', ' ', $field));
            $rows[$label] = match (true) {
                $field === 'privacy_agree' => 'Agreed',
                $field === 'booking_date' => Carbon::parse($value)->format('l j F Y'),
                is_array($value) => implode(', ', $value),
                default => (string) $value,
            };
        }

        return $rows;
    }

    /**
     * @return array<string, string>
     */
    private function longAnswers(): array
    {
        return collect(self::LONG)
            ->filter(fn (string $field) => filled($this->details[$field] ?? null))
            ->mapWithKeys(fn (string $field) => [self::LABELS[$field] => $this->details[$field]])
            ->all();
    }

    /**
     * The visitor chose the file name, so keep only harmless characters.
     */
    private function safeFileName(): string
    {
        $name = pathinfo($this->cv->getClientOriginalName(), PATHINFO_FILENAME);
        $name = trim(mb_substr(preg_replace('/[^\pL\pN _-]+/u', '', $name) ?? '', 0, 80));

        return ($name ?: 'cv').'.'.strtolower($this->cv->getClientOriginalExtension());
    }
}
