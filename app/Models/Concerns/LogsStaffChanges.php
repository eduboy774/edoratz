<?php

namespace App\Models\Concerns;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/** Records who changed what in the admin panel (AD-11). Visitors and seeders are not staff, so they are not logged. */
trait LogsStaffChanges
{
    use LogsActivity {
        shouldLogEvent as private activityAllows;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty()->dontLogEmptyChanges();
    }

    protected function shouldLogEvent(string $eventName): bool
    {
        return auth()->check() && $this->activityAllows($eventName);
    }
}
