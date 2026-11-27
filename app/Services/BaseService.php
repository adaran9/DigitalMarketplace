<?php

namespace App\Services;

use Closure;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** Shared plumbing for domain services. */
abstract class BaseService
{
    /** @template T  @param Closure(): T $callback  @return T */
    protected function transaction(Closure $callback): mixed
    {
        return DB::transaction($callback);
    }

    /**
     * Notifications must never roll back or break the business action that triggered them
     * (the order is paid, the message is stored...). Failures are logged instead.
     */
    protected function sendMailSafely(string|array $to, Mailable $mail, array $context = []): void
    {
        try {
            Mail::to($to)->send($mail);
        } catch (\Throwable $e) {
            Log::error(static::class.': email failed', $context + ['mail' => $mail::class, 'error' => $e->getMessage()]);
        }
    }

    protected function adminAddress(): string
    {
        return (string) config('mail.admin_address');
    }
}
