<?php

namespace App\Mail;

use App\Models\NewsletterSubscriber;
use Illuminate\Mail\Mailables\Headers;

/** Newsletter emails always carry a one-click unsubscribe header. */
abstract class AbstractNewsletterMail extends AbstractMarkdownMail
{
    public function __construct(public NewsletterSubscriber $subscriber) {}

    public function headers(): Headers
    {
        return new Headers(text: ['List-Unsubscribe' => '<'.$this->subscriber->unsubscribeUrl().'>']);
    }
}
