<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\Engagement\ContactServiceInterface;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends AdminController
{
    public function index(): View
    {
        return view('admin.messages.index', ['messages' => ContactMessage::latest()->paginate(20)]);
    }

    public function show(ContactMessage $message, ContactServiceInterface $contact): View
    {
        $contact->markRead($message);

        return view('admin.messages.show', compact('message'));
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', __('Message deleted.'));
    }
}
