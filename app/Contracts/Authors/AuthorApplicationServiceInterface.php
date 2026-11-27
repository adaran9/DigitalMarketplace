<?php

namespace App\Contracts\Authors;

use App\Models\Admin;
use App\Models\AuthorApplication;
use App\Models\User;

interface AuthorApplicationServiceInterface
{
    public function latestFor(User $user): ?AuthorApplication;

    /** @throws \App\Exceptions\Business\ApplicationAlreadyPendingException */
    public function submit(User $user, array $data): AuthorApplication;

    public function review(AuthorApplication $application, Admin $reviewer, bool $approve, ?string $note = null): void;
}
