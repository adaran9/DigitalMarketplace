<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Mail\Mailables\Address;

/** Internal notification: someone used the contact form. */
class ContactMessageReceived extends AbstractMarkdownMail
{
    public function __construct(public ContactMessage $contactMessage) {}

    protected function subjectLine(): string
    {
        return 'New contact message: '.$this->contactMessage->subject;
    }

    protected function markdownView(): string
    {
        return 'emails.contact.received';
    }

    protected function replyToAddresses(): array
    {
        return [new Address($this->contactMessage->email, $this->contactMessage->name)];
    }
}
