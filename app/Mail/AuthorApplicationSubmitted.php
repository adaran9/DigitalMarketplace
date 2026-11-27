<?php

namespace App\Mail;

use App\Models\AuthorApplication;

class AuthorApplicationSubmitted extends AbstractMarkdownMail
{
    public function __construct(public AuthorApplication $application) {}

    protected function subjectLine(): string
    {
        return 'New author application: '.$this->application->user->name;
    }

    protected function markdownView(): string
    {
        return 'emails.author.submitted';
    }
}
