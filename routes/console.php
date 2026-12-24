<?php

use Illuminate\Support\Facades\Schedule;

// run every minute, command itself decides which monitors are due
// on server add one cron entry: * * * * * php artisan schedule:run
Schedule::command('monitors:check')->everyMinute();
