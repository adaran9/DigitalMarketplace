<?php

namespace App\Mail;

use App\Models\NewsletterSubscriber;
use Illuminate\Support\Collection;

/** Periodic "what's new" email. */
class NewsletterDigest extends AbstractNewsletterMail
{
    public function __construct(NewsletterSubscriber $subscriber, public Collection $products, public Collection $posts)
    {
        parent::__construct($subscriber);
    }

    protected function subjectLine(): string
    {
        return __('New on :app this week', ['app' => config('app.name')]);
    }

    protected function markdownView(): string
    {
        return 'emails.newsletter.digest';
    }
}
