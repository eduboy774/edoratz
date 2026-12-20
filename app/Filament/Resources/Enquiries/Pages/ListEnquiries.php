<?php

namespace App\Filament\Resources\Enquiries\Pages;

use App\Enums\Role;
use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Support\CsvExport;
use App\Models\Enquiry;
use Filament\Actions\Action;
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
            $this->deleteOldAction(),
        ];
    }

    /** NF-06. A person decides; nothing is deleted on a timer. */
    private function deleteOldAction(): Action
    {
        return Action::make('deleteOld')->label('Delete old enquiries')->icon('lucide-trash-2')->color('danger')
            ->visible(fn () => auth()->user()->hasRole(Role::SuperAdmin) && Enquiry::expired()->exists())
            ->requiresConfirmation()
            ->modalDescription(fn () => Enquiry::expired()->count().' enquiries are more than '.Enquiry::KEEP_MONTHS.' months old. They will be deleted for good.')
            ->successNotificationTitle('Deleted')
            ->action(function (Action $action) {
                $count = Enquiry::expired()->delete();
                activity()->event('deleted')->log("{$count} enquiries more than ".Enquiry::KEEP_MONTHS.' months old');
                $action->success();
            });
    }
}
