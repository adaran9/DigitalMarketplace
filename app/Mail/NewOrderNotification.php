<?php

namespace App\Mail;

use App\Models\Order;

class NewOrderNotification extends AbstractMarkdownMail
{
    public function __construct(public Order $order) {}

    protected function subjectLine(): string
    {
        return 'New order '.$this->order->number;
    }

    protected function markdownView(): string
    {
        return 'emails.orders.new';
    }
}
