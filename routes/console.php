<?php

use Illuminate\Support\Facades\Schedule;

// Sends waiting emails. A cPanel host runs the scheduler from cron, so no separate worker is needed.
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3 --backoff=60')->everyMinute()->withoutOverlapping(5);

// The activity log keeps one year
Schedule::command('activitylog:clean --force')->daily();
