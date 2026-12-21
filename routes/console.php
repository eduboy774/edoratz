<?php

use Illuminate\Support\Facades\Schedule;

// Sends waiting emails. A cPanel host runs the scheduler from cron, so no separate worker is needed.
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3 --backoff=60')->everyMinute()->withoutOverlapping(5);

// The activity log keeps one year
Schedule::command('activitylog:clean --force')->daily();

// Backups (NF-07): clear those older than 14 days, make today's, then email the super admins if one is missing
Schedule::command('backup:clean')->dailyAt('01:30');
Schedule::command('backup:run')->dailyAt('02:00');
Schedule::command('backup:monitor')->dailyAt('08:00');
