<?php

namespace App\Enums;

enum PlatformRole: string
{
    case User = 'user';
    case ContentAdmin = 'content_admin';
    case SuperAdmin = 'super_admin';

    public function isAdmin(): bool
    {
        return $this !== self::User;
    }
}
