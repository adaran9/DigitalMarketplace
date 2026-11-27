<?php

namespace App\Mail;

use App\Models\AuthorApplication;

class AuthorApplicationReviewed extends AbstractMarkdownMail
{
    public function __construct(public AuthorApplication $application) {}

    protected function subjectLine(): string
    {
        return 'Your author application was '.__($this->application->status);
    }

    protected function markdownView(): string
    {
        return 'emails.author.reviewed';
    }
}
