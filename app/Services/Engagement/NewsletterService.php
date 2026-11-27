<?php

namespace App\Services\Engagement;

use App\Contracts\Engagement\NewsletterServiceInterface;
use App\Mail\NewsletterDigest;
use App\Mail\NewsletterWelcome;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use App\Models\Product;
use App\Services\BaseService;
use Illuminate\Support\Facades\Mail;

class NewsletterService extends BaseService implements NewsletterServiceInterface
{
    public function subscribe(string $email, string $locale, string $source = 'footer'): bool
    {
        $subscriber = NewsletterSubscriber::firstOrNew(['email' => strtolower(trim($email))]);
        if ($subscriber->exists && ! $subscriber->unsubscribed_at) {
            return false;
        }

        $subscriber->fill(['unsubscribed_at' => null, 'locale' => $locale, 'source' => $source])->save();
        $this->sendMailSafely($subscriber->email, new NewsletterWelcome($subscriber), ['subscriber' => $subscriber->id]);

        return true;
    }

    public function unsubscribe(string $token): NewsletterSubscriber
    {
        $subscriber = NewsletterSubscriber::where('token', $token)->firstOrFail();
        $subscriber->update(['unsubscribed_at' => $subscriber->unsubscribed_at ?? now()]);

        return $subscriber;
    }

    public function sendDigest(int $days = 7, bool $dryRun = false): array
    {
        $since = now()->subDays($days);
        $products = Product::published()->where('updated_at', '>=', $since)->latest()->limit(6)->get();
        $posts = Post::published()->where('published_at', '>=', $since)->latest('published_at')->limit(3)->get();

        $sent = 0;
        if ($products->isNotEmpty() || $posts->isNotEmpty()) {
            NewsletterSubscriber::active()->chunkById(100, function ($subscribers) use ($products, $posts, $dryRun, &$sent) {
                foreach ($subscribers as $subscriber) {
                    if (! $dryRun) {
                        Mail::to($subscriber->email)->locale($subscriber->locale)->send(new NewsletterDigest($subscriber, $products, $posts));
                        $subscriber->update(['last_sent_at' => now()]);
                    }
                    $sent++;
                }
            });
        }

        return ['sent' => $sent, 'products' => $products->count(), 'posts' => $posts->count()];
    }
}
