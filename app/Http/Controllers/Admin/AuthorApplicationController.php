<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\Authors\AuthorApplicationServiceInterface;
use App\Http\Requests\Admin\ReviewAuthorApplicationRequest;
use App\Models\AuthorApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthorApplicationController extends AdminController
{
    public function index(): View
    {
        $status = $this->statusFilter('pending');

        return view('admin.author-applications.index', [
            'applications' => AuthorApplication::with(['user', 'reviewer:id,name'])
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest()->paginate(20)->withQueryString(),
            'counts' => AuthorApplication::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function review(ReviewAuthorApplicationRequest $request, AuthorApplication $application, AuthorApplicationServiceInterface $applications): RedirectResponse
    {
        abort_unless($application->isPending(), 422, 'Application already reviewed.');

        $approve = $request->approved();
        $applications->review($application, $this->admin(), $approve, $request->validated('admin_note'));

        return $this->backWithSuccess($approve
            ? __(':name is now an author.', ['name' => $application->user->name])
            : __('Application from :name was rejected.', ['name' => $application->user->name]));
    }
}
