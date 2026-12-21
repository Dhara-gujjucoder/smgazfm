<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Log;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::command('app:after-due-date-reminder')->daily();

Schedule::command('app:after-due-date-reminder-learning-path-reminder')->daily();

Schedule::command('app:due-date-approaching-learning-path-reminder')->daily();

Schedule::command('app:due-date-approaching-reminder')->daily();

Schedule::command('app:update-certificate-status')->daily();

Schedule::command('app:update-course-certificate-status')->daily();

Schedule::command('app:scheduling-due-date-approaching-reminder')->daily();

Schedule::command('app:scheduling-due-date-certificate-exp-reminder')->daily();