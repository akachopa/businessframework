<?php

namespace App\Policies;

use App\Models\FrameworkDocument;
use App\Models\User;

class FrameworkDocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, FrameworkDocument $frameworkDocument): bool
    {
        return $frameworkDocument->business->isAccessibleBy($user);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, FrameworkDocument $frameworkDocument): bool
    {
        return $frameworkDocument->business->canBeEditedBy($user);
    }

    public function delete(User $user, FrameworkDocument $frameworkDocument): bool
    {
        return $frameworkDocument->business->canBeEditedBy($user);
    }

    public function restore(User $user, FrameworkDocument $frameworkDocument): bool
    {
        return $frameworkDocument->business->canBeEditedBy($user);
    }

    public function forceDelete(User $user, FrameworkDocument $frameworkDocument): bool
    {
        return $frameworkDocument->business->owner_id === $user->id;
    }

    public function complete(User $user, FrameworkDocument $frameworkDocument): bool
    {
        return $this->update($user, $frameworkDocument);
    }

    public function review(User $user, FrameworkDocument $frameworkDocument): bool
    {
        return $this->update($user, $frameworkDocument);
    }

    public function duplicate(User $user, FrameworkDocument $frameworkDocument): bool
    {
        return $this->update($user, $frameworkDocument);
    }
}
