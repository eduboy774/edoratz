<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case Received = 'received';
    case Shortlisted = 'shortlisted';
    case Interview = 'interview';
    case Accepted = 'accepted';
    case NotSelected = 'not_selected';
}
