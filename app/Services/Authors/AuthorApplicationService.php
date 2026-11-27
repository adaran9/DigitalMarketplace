<?php

namespace App\Services\Authors;

use App\Contracts\Authors\AuthorApplicationServiceInterface;
use App\Enums\AuthorApplicationStatus as Status;
use App\Enums\UserType;
use App\Exceptions\Business\ApplicationAlreadyPendingException;
use App\Mail\AuthorApplicationReviewed;
use App\Mail\AuthorApplicationSubmitted;
use App\Models\Admin;
use App\Models\AuthorApplication;
use App\Models\User;
use App\Services\BaseService;

class AuthorApplicationService extends BaseService implements AuthorApplicationServiceInterface
{
    public function latestFor(User $user): ?AuthorApplication
    {
        // Always query: a cached relation could hide an application submitted moments ago.
        return $user->authorApplications()->latest('id')->first();
    }

    public function submit(User $user, array $data): AuthorApplication
    {
        $application = $this->transaction(function () use ($user, $data) {
            User::whereKey($user->id)->lockForUpdate()->first(); // one submission at a time per user

            if ($this->latestFor($user)?->isPending()) {
                throw new ApplicationAlreadyPendingException(__('Your application is already under review.'));
            }

            return $user->authorApplications()->create([
                'portfolio_url' => $data['portfolio_url'],
                'specialty' => $data['specialty'],
                'about' => $data['about'],
                'status' => Status::Pending->value,
            ]);
        });

        $this->sendMailSafely($this->adminAddress(), new AuthorApplicationSubmitted($application), ['application' => $application->id]);

        return $application;
    }

    public function review(AuthorApplication $application, Admin $reviewer, bool $approve, ?string $note = null): void
    {
        $this->transaction(function () use ($application, $reviewer, $approve, $note) {
            $application->update([
                'status' => ($approve ? Status::Approved : Status::Rejected)->value,
                'admin_note' => $note,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);
            if ($approve) {
                $application->user->update(['user_type' => UserType::Author->value]);
            }
        });

        $this->sendMailSafely([$application->user->email], new AuthorApplicationReviewed($application), ['application' => $application->id]);
    }
}
