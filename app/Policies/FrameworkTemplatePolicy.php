<?php

namespace App\Policies;

use App\Models\FrameworkTemplate;
use App\Models\User;

class FrameworkTemplatePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, FrameworkTemplate $frameworkTemplate): bool
    {
        return $frameworkTemplate->published_at !== null || $user->isPlatformAdmin();
    }

    public function use(User $user, FrameworkTemplate $frameworkTemplate): bool
    {
        return $frameworkTemplate->published_at !== null && $frameworkTemplate->framework->isActive();
    }
}
