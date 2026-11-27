<?php

namespace App\Mail;

use App\Models\ContactMessage;

/** Auto-reply to the visitor. */
class ContactMessageConfirmation extends AbstractMarkdownMail
{
    public function __construct(public ContactMessage $contactMessage) {}

    protected function subjectLine(): string
    {
        return __('We received your message');
    }

    protected function markdownView(): string
    {
        return 'emails.contact.confirmation';
    }
}
