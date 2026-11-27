<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Base for the app's markdown emails: subclasses only provide a subject and a view. */
abstract class AbstractMarkdownMail extends Mailable
{
    use Queueable, SerializesModels;

    abstract protected function subjectLine(): string;

    /** Markdown view name, e.g. "emails.orders.confirmation". */
    abstract protected function markdownView(): string;

    /** @return list<Address> */
    protected function replyToAddresses(): array
    {
        return [];
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->subjectLine(), replyTo: $this->replyToAddresses());
    }

    public function content(): Content
    {
        return new Content(markdown: $this->markdownView());
    }
}
