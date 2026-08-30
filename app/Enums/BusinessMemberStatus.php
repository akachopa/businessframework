<?php

namespace App\Enums;

enum BusinessMemberStatus: string
{
    case Active = 'active';
    case Invited = 'invited';
    case Inactive = 'inactive';
}
