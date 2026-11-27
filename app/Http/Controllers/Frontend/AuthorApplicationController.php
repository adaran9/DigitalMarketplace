<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Authors\AuthorApplicationServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Engagement\AuthorApplicationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthorApplicationController extends Controller
{
    public function __construct(private readonly AuthorApplicationServiceInterface $applications) {}

    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()->isAuthor()) {
            return redirect()->route('author.products.index');
        }

        return view('frontend.dashboard.author-application', ['application' => $this->applications->latestFor($request->user())]);
    }

    public function store(AuthorApplicationRequest $request): RedirectResponse
    {
        $this->applications->submit($request->user(), $request->validated());

        return redirect()->route('author-application.show')->with('toast', __('Application sent! We will review it and email you the result.'));
    }
}
