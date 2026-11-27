<?php

namespace App\Services\Engagement;

use App\Contracts\Engagement\ContactServiceInterface;
use App\Mail\ContactMessageConfirmation;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Services\BaseService;

class ContactService extends BaseService implements ContactServiceInterface
{
    public function submit(array $data): ContactMessage
    {
        // Stored first: a mail outage must never lose the message.
        $message = ContactMessage::create($data);

        $this->sendMailSafely($this->adminAddress(), new ContactMessageReceived($message), ['contact_message' => $message->id]);
        $this->sendMailSafely([['email' => $message->email, 'name' => $message->name]], new ContactMessageConfirmation($message), ['contact_message' => $message->id]);

        return $message;
    }

    public function markRead(ContactMessage $message): void
    {
        if (! $message->read_at) {
            $message->update(['read_at' => now()]);
        }
    }
}
