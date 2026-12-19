<?php

namespace App\Enums;

enum ProgramMode: string
{
    case Onsite = 'onsite';
    case Online = 'online';
    case Hybrid = 'hybrid';
}
