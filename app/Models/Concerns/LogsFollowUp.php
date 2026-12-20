<?php

namespace App\Models\Concerns;

use Spatie\Activitylog\Support\LogOptions;

/**
 * For enquiries and applications. The log keeps the status and says when notes changed, but never copies
 * a person's details or the notes themselves, so deleting the record really removes them.
 */
trait LogsFollowUp
{
    use LogsStaffChanges;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['status', 'assigned_to'])->logOnlyDirty();
    }

    public function getDescriptionForEvent(string $eventName): string
    {
        return $eventName === 'updated' && $this->wasChanged('notes') ? 'updated, with new notes' : $eventName;
    }
}
