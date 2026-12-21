<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ProgramMode: string implements HasLabel
{
    case Onsite = 'onsite';
    case Online = 'online';
    case Hybrid = 'hybrid';

    public function getLabel(): string
    {
        return __('site.academy.modes.'.$this->value);
    }
}
