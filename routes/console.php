<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Weekly "what's new" newsletter (needs the scheduler: `php artisan schedule:work` locally, cron in production).
\Illuminate\Support\Facades\Schedule::command('newsletter:send')->weeklyOn(1, '09:00');
