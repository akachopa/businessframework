<?php

namespace App\Policies;

use App\Models\DocumentComparison;
use App\Models\User;

class DocumentComparisonPolicy
{
    public function view(User $user, DocumentComparison $documentComparison): bool
    {
        return $documentComparison->user_id === $user->id
            || $documentComparison->business->isAccessibleBy($user);
    }

    public function create(User $user): bool
    {
        return true;
    }
}
