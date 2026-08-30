<?php

namespace App\Enums;

enum DocumentLinkType: string
{
    case Import = 'import';
    case Duplicate = 'duplicate';
    case Journey = 'journey';
    case Related = 'related';
}
