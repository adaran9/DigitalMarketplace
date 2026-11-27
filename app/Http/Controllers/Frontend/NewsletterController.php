<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Engagement\NewsletterServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Engagement\SubscribeRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function __construct(private readonly NewsletterServiceInterface $newsletter) {}

    public function store(SubscribeRequest $request): JsonResponse|RedirectResponse
    {
        $isNew = $this->newsletter->subscribe($request->validated('email'), app()->getLocale());

        $message = $isNew
            ? __('Thanks for subscribing! Check your inbox for a confirmation email.')
            : __('You are already subscribed. Thanks for staying with us!');

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'already' => ! $isNew])
            : back()->with('toast', $message);
    }

    public function unsubscribe(string $token): View
    {
        return view('frontend.newsletter.unsubscribed', ['subscriber' => $this->newsletter->unsubscribe($token)]);
    }
}
