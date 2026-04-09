<?php

use App\Jobs\SendDueTaskRemindersJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new SendDueTaskRemindersJob)->dailyAt('09:00');

Schedule::command('tasks:prune-cache')->weeklyOn(0, '3:00');
