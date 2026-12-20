<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/** Staff roles (SRS section 6.1). */
enum Role: string implements HasLabel
{
    case SuperAdmin = 'super_admin';
    case Editor = 'editor';
    case CompanyManager = 'company_manager';
    case AcademyOfficer = 'academy_officer';

    public function getLabel(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super admin',
            self::Editor => 'Editor',
            self::CompanyManager => 'Company manager',
            self::AcademyOfficer => 'Academy officer',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Can do everything, including staff and site settings.',
            self::Editor => 'Can edit companies, services, pages, programs, questions and photos.',
            self::CompanyManager => 'Can see and answer the enquiries of the companies you choose below.',
            self::AcademyOfficer => 'Can see and manage Academy applications only.',
        };
    }
}
