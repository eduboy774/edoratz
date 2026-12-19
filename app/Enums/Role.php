<?php

namespace App\Enums;

/** Staff roles (SRS section 6.1). */
enum Role: string
{
    case SuperAdmin = 'super_admin';
    case Editor = 'editor';
    case CompanyManager = 'company_manager';
    case AcademyOfficer = 'academy_officer';
}
