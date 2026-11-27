<?php

namespace App\Mail;

class NewsletterWelcome extends AbstractNewsletterMail
{

    protected function subjectLine(): string
    {
        return __('Welcome to the :app newsletter', ['app' => config('app.name')]);
    }

    protected function markdownView(): string
    {
        return 'emails.newsletter.welcome';
    }
}
