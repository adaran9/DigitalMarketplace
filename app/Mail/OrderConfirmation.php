<?php

namespace App\Mail;

use App\Models\Order;

class OrderConfirmation extends AbstractMarkdownMail
{
    public function __construct(public Order $order) {}

    protected function subjectLine(): string
    {
        return 'Your order '.$this->order->number.' is confirmed';
    }

    protected function markdownView(): string
    {
        return 'emails.orders.confirmation';
    }
}
