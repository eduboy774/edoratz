<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ApplicationStatus: string implements HasColor, HasLabel
{
    case Received = 'received';
    case Shortlisted = 'shortlisted';
    case Interview = 'interview';
    case Accepted = 'accepted';
    case NotSelected = 'not_selected';

    public function getLabel(): string
    {
        return $this === self::NotSelected ? 'Not selected' : $this->name;
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Received => 'warning',
            self::Shortlisted, self::Interview => 'info',
            self::Accepted => 'success',
            self::NotSelected => 'gray',
        };
    }
}
