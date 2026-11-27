<?php

namespace App\Contracts\Engagement;

use App\Models\ContactMessage;

interface ContactServiceInterface
{
    public function submit(array $data): ContactMessage;

    public function markRead(ContactMessage $message): void;
}
