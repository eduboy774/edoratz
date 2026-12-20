<?php

namespace App\Filament\Resources\Enquiries\Pages;

use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Support\CsvExport;
use App\Models\Enquiry;
use Filament\Resources\Pages\ListRecords;

class ListEnquiries extends ListRecords
{
    protected static string $resource = EnquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CsvExport::make('enquiries', [
                'Received' => 'created_at',
                'Name' => 'name',
                'Phone' => 'phone',
                'Email' => 'email',
                'Company' => 'company.name',
                'Service' => fn (Enquiry $enquiry) => $enquiry->service?->title,
                'Message' => 'message',
                'Status' => 'status',
                'Assigned to' => 'assignee.name',
                'Notes' => 'notes',
            ]),
        ];
    }
}
