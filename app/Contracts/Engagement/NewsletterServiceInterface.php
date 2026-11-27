<?php

namespace App\Contracts\Engagement;

use App\Models\NewsletterSubscriber;

interface NewsletterServiceInterface
{
    /** @return bool true for a new (or re-activated) subscription, false if already active */
    public function subscribe(string $email, string $locale, string $source = 'footer'): bool;

    public function unsubscribe(string $token): NewsletterSubscriber;

    /** @return array{sent: int, products: int, posts: int} */
    public function sendDigest(int $days = 7, bool $dryRun = false): array;
}
