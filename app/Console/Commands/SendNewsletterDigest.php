<?php

namespace App\Console\Commands;

use App\Contracts\Engagement\NewsletterServiceInterface;
use Illuminate\Console\Command;

/**
 * Emails active subscribers the products/posts published since the last digest.
 * Scheduled weekly in routes/console.php; run manually with:  php artisan newsletter:send
 */
class SendNewsletterDigest extends Command
{
    protected $signature = 'newsletter:send {--days=7 : Include content from the last N days} {--dry : Show what would be sent without sending}';

    protected $description = 'Send the "what\'s new" newsletter to all active subscribers';

    public function handle(NewsletterServiceInterface $newsletter): int
    {
        $result = $newsletter->sendDigest((int) $this->option('days'), (bool) $this->option('dry'));

        if ($result['products'] === 0 && $result['posts'] === 0) {
            $this->info('Nothing new to send.');

            return self::SUCCESS;
        }

        $this->info(sprintf('%s %d subscriber(s): %d products, %d posts.',
            $this->option('dry') ? '[dry run] Would send to' : 'Sent to', $result['sent'], $result['products'], $result['posts']));

        return self::SUCCESS;
    }
}
