<?php

namespace App\Filament\Resources\Applications\Pages;

use App\Filament\Resources\Applications\ApplicationResource;
use App\Filament\Support\CsvExport;
use App\Models\AcademyApplication;
use Filament\Resources\Pages\ListRecords;

class ListApplications extends ListRecords
{
    protected static string $resource = ApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CsvExport::make('applications', [
                'Reference' => 'reference',
                'Received' => 'created_at',
                'Name' => 'full_name',
                'Phone' => 'phone',
                'Email' => 'email',
                'Gender' => 'gender',
                'Region' => 'region',
                'College or university' => 'institution',
                'Course studied' => 'course',
                'Graduation year' => 'graduation_year',
                'Program' => fn (AcademyApplication $application) => $application->program->title,
                'Why they want to join' => 'motivation',
                'Status' => 'status',
                'Notes' => 'notes',
            ]),
        ];
    }
}
