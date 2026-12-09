<?php

namespace App\Policies;

use App\Models\Business;
use App\Models\User;

class BusinessPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Business $business): bool
    {
        if ($business->status === Business::STATUS_APPROVED && $business->is_active) {
            return true;
        }

        return $user !== null && ($user->isAdmin() || $business->user_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isOwner();
    }

    public function update(User $user, Business $business): bool
    {
        return $user->isAdmin() || $business->user_id === $user->id;
    }

    public function delete(User $user, Business $business): bool
    {
        return $user->isAdmin() || $business->user_id === $user->id;
    }

    public function verify(User $user, Business $business): bool
    {
        return $user->isAdmin();
    }

    public function promote(User $user, Business $business): bool
    {
        return ($user->isAdmin() || $business->user_id === $user->id)
            && $business->status === Business::STATUS_APPROVED;
    }
}
