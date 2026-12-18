<?php

namespace App\Policies;

use App\Models\Business;
use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function create(User $user, Business $business): bool
    {
        return $user->is_active
            && $business->status === Business::STATUS_APPROVED
            && $business->user_id !== $user->id;
    }

    public function update(User $user, Review $review): bool
    {
        return $user->isAdmin() || $review->user_id === $user->id;
    }

    public function delete(User $user, Review $review): bool
    {
        return $user->isAdmin() || $review->user_id === $user->id;
    }

    public function reply(User $user, Review $review): bool
    {
        return $user->isAdmin() || ($user->isOwner() && $review->business?->user_id === $user->id);
    }

    public function moderate(User $user, Review $review): bool
    {
        return $user->isAdmin();
    }
}
