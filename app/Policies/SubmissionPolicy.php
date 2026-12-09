<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function view(User $user, Submission $submission): bool
    {
        return $user->isAdmin() || $submission->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Submission $submission): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $submission->user_id === $user->id
            && in_array($submission->status, [Submission::STATUS_PENDING, Submission::STATUS_REVISION_REQUIRED], true);
    }

    public function review(User $user, Submission $submission): bool
    {
        return $user->isAdmin();
    }
}
