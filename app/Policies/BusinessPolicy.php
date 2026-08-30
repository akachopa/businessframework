<?php

namespace App\Policies;

use App\Models\Business;
use App\Models\User;

class BusinessPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Business $business): bool
    {
        return $business->isAccessibleBy($user);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Business $business): bool
    {
        return $business->canBeEditedBy($user);
    }

    public function delete(User $user, Business $business): bool
    {
        return $business->owner_id === $user->id;
    }

    public function restore(User $user, Business $business): bool
    {
        return $business->owner_id === $user->id;
    }

    public function forceDelete(User $user, Business $business): bool
    {
        return $business->owner_id === $user->id;
    }
}
