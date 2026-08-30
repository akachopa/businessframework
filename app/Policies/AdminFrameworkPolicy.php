<?php

namespace App\Policies;

use App\Models\User;

class AdminFrameworkPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isPlatformAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isPlatformAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isPlatformAdmin();
    }

    public function update(User $user): bool
    {
        return $user->isPlatformAdmin();
    }
}
