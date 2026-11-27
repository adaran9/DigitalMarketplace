<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Engagement\ContactServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\ContactMessageRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('frontend.contact.index');
    }

    public function store(ContactMessageRequest $request, ContactServiceInterface $contact): RedirectResponse
    {
        $contact->submit($request->validated());

        return redirect()->route('contact')->with('status', __('Thanks! Your message has been sent. We will get back to you soon.'));
    }
}
